<?php

namespace App\Services;

use App\Models\Deposit;
use App\Models\Notification;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\Transaction;
use App\Models\Referral;
use App\Models\User;
use App\Models\Withdrawal;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    /**
     * Atomic balance mutation with row locking and optional transaction record.
     */
    public function credit(User $user, float $amount, array $meta = []): void
    {
        $this->mutate($user, $amount, 'credit', $meta);
    }

    public function debit(User $user, float $amount, array $meta = []): void
    {
        $this->mutate($user, $amount, 'debit', $meta);
    }

    protected function mutate(User $user, float $amount, string $direction, array $meta): void
    {
        DB::transaction(function () use ($user, $amount, $direction, $meta) {
            $locked = User::where('id', $user->id)->lockForUpdate()->first();
            $column = $meta['balance_type'] ?? 'balance';

            if (!in_array($column, ['balance', 'pending_balance', 'bonus_balance', 'referral_balance'])) {
                throw new Exception("Invalid balance type: {$column}");
            }

            $current = (float) $locked->{$column};
            if ($direction === 'debit' && $current < $amount) {
                throw new Exception('Insufficient balance.');
            }

            $locked->{$column} = $direction === 'credit' ? $current + $amount : $current - $amount;

            if (($meta['stat'] ?? null) === 'earned') {
                $locked->total_earned += $amount;
            }
            if (($meta['stat'] ?? null) === 'withdrawn') {
                $locked->total_withdrawn += $amount;
            }
            if (($meta['stat'] ?? null) === 'deposited') {
                $locked->total_deposited += $amount;
            }
            $locked->save();

            if (!empty($meta['record'])) {
                Transaction::create([
                    'user_id' => $locked->id,
                    'type' => $meta['type'] ?? 'admin_adjustment',
                    'balance_type' => $column,
                    'direction' => $direction,
                    'amount' => $amount,
                    'balance_after' => (float) $locked->{$column},
                    'description' => $meta['description'] ?? null,
                    'reference_type' => $meta['reference_type'] ?? null,
                    'reference_id' => $meta['reference_id'] ?? null,
                    'status' => $meta['status'] ?? 'completed',
                ]);
            }
        });
    }

    /**
     * Approve a task submission: move pending -> balance and pay the reward.
     */
    public function approveTaskSubmission(TaskSubmission $submission, ?string $note = null): void
    {
        DB::transaction(function () use ($submission, $note) {
            $locked = TaskSubmission::where('id', $submission->id)->lockForUpdate()->first();
            if ($locked->status !== 'pending') {
                throw new Exception('Submission has already been processed.');
            }

            $task = Task::where('id', $locked->task_id)->lockForUpdate()->first();
            $user = User::where('id', $locked->user_id)->lockForUpdate()->first();

            $reward = (float) $task->reward;

            if ($task->isCustomerTask() && $task->budget_spent + $reward > $task->budget) {
                throw new Exception('Task budget has been exhausted.');
            }

            $locked->status = 'approved';
            $locked->admin_note = $note;
            $locked->reviewed_at = now();
            $locked->save();

            $task->completed_slots = ($task->completed_slots ?? 0) + 1;
            $wasCompleted = false;
            if ($task->isCustomerTask()) {
                $task->budget_spent = round((float) $task->budget_spent + $reward, 2);
                if ($task->budget_spent >= $task->budget) {
                    $task->status = 'completed';
                    $wasCompleted = true;
                } elseif ($task->budget > 0 && !$task->low_budget_notified && ($task->budget_spent / $task->budget) >= 0.8) {
                    $task->low_budget_notified = true;
                }
            } elseif ($task->total_slots > 0 && $task->completed_slots >= $task->total_slots) {
                $task->status = 'completed';
                $wasCompleted = true;
            }
            $task->save();

            // Release pending and credit main balance
            $user->pending_balance = max(0, (float) $user->pending_balance - $reward);
            $user->balance += $reward;
            $user->total_earned += $reward;
            $user->tasks_completed = ($user->tasks_completed ?? 0) + 1;
            $user->save();

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'task_reward',
                'balance_type' => 'balance',
                'direction' => 'credit',
                'amount' => $reward,
                'balance_after' => (float) $user->balance,
                'description' => "Reward for task: {$task->title}",
                'reference_type' => 'task',
                'reference_id' => $task->id,
                'status' => 'completed',
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Task Approved',
                'message' => "Your submission for \"{$task->title}\" was approved and {$reward} credited to your wallet.",
                'type' => 'task',
                'link' => route('tasks.my'),
            ]);

            if ($task->isCustomerTask() && $task->owner) {
                Notification::create([
                    'user_id' => $task->owner->id,
                    'title' => 'Submission Approved',
                    'message' => "A submission for \"{$task->title}\" was approved. Budget spent: " . number_format($task->budget_spent, 2) . " / " . number_format($task->budget, 2),
                    'type' => 'task',
                    'link' => route('customer.tasks.show', $task),
                ]);
                if ($wasCompleted) {
                    Notification::create([
                        'user_id' => $task->owner->id,
                        'title' => 'Task Completed',
                        'message' => "Your task \"{$task->title}\" is complete. The full budget has been utilized.",
                        'type' => 'task',
                        'link' => route('customer.tasks.show', $task),
                    ]);
                } elseif ($task->low_budget_notified && $task->status === 'active') {
                    Notification::create([
                        'user_id' => $task->owner->id,
                        'title' => 'Task Budget is Low',
                        'message' => "Your task \"{$task->title}\" has used 80% of its budget. Add more budget to keep it running.",
                        'type' => 'withdrawal',
                        'link' => route('customer.tasks.show', $task),
                    ]);
                }
            }

            $this->rewardReferrers($user, $reward);
        });
    }

    /**
     * Reject a task submission and release pending balance.
     */
    public function rejectTaskSubmission(TaskSubmission $submission, string $note): void
    {
        DB::transaction(function () use ($submission, $note) {
            $locked = TaskSubmission::where('id', $submission->id)->lockForUpdate()->first();
            if ($locked->status !== 'pending') {
                throw new Exception('Submission has already been processed.');
            }

            $task = Task::where('id', $locked->task_id)->first();
            $user = User::where('id', $locked->user_id)->lockForUpdate()->first();

            $reward = (float) $task->reward;
            $user->pending_balance = max(0, (float) $user->pending_balance - $reward);
            $user->save();

            $locked->status = 'rejected';
            $locked->admin_note = $note;
            $locked->reviewed_at = now();
            $locked->save();

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Task Rejected',
                'message' => "Your submission for \"{$task->title}\" was rejected. Reason: {$note}",
                'type' => 'task',
                'link' => route('tasks.my'),
            ]);
        });
    }

    /**
     * Approve a manual deposit and credit user balance.
     */
    public function approveDeposit(Deposit $deposit, ?string $note = null): void
    {
        DB::transaction(function () use ($deposit, $note) {
            $locked = Deposit::where('id', $deposit->id)->lockForUpdate()->first();
            if ($locked->status !== 'pending') {
                throw new Exception('Deposit is not pending.');
            }

            $user = User::where('id', $locked->user_id)->lockForUpdate()->first();

            $locked->status = 'approved';
            $locked->admin_note = $note;
            $locked->processed_at = now();
            $locked->save();

            $user->balance += (float) $locked->amount;
            $user->total_deposited += (float) $locked->amount;
            $user->save();

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'deposit',
                'balance_type' => 'balance',
                'direction' => 'credit',
                'amount' => (float) $locked->amount,
                'balance_after' => (float) $user->balance,
                'description' => "Deposit approved via " . ucfirst($locked->method),
                'reference_type' => 'deposit',
                'reference_id' => $locked->id,
                'status' => 'completed',
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Deposit Approved',
                'message' => "Your deposit of " . number_format($locked->amount, 2) . " has been approved and added to your balance.",
                'type' => 'deposit',
                'link' => route('user.wallet'),
            ]);
        });
    }

    public function rejectDeposit(Deposit $deposit, string $note): void
    {
        DB::transaction(function () use ($deposit, $note) {
            $locked = Deposit::where('id', $deposit->id)->lockForUpdate()->first();
            if ($locked->status !== 'pending') {
                throw new Exception('Deposit is not pending.');
            }
            $locked->status = 'rejected';
            $locked->admin_note = $note;
            $locked->processed_at = now();
            $locked->save();

            Notification::create([
                'user_id' => $locked->user_id,
                'title' => 'Deposit Rejected',
                'message' => "Your deposit of " . number_format($locked->amount, 2) . " was rejected. Reason: {$note}",
                'type' => 'deposit',
                'link' => route('user.wallet'),
            ]);
        });
    }

    /**
     * User requests a withdrawal. Funds are locked immediately from available balance.
     */
    public function requestWithdrawal(User $user, array $data): Withdrawal
    {
        return DB::transaction(function () use ($user, $data) {
            $locked = User::where('id', $user->id)->lockForUpdate()->first();

            $amount = (float) $data['amount'];
            $minAmount = (float) setting('withdraw_min', 10);
            $chargePercent = (float) setting('withdraw_charge', 2);
            $available = $locked->availableBalance();

            if ($amount < $minAmount) {
                throw new Exception("Minimum withdrawal amount is " . number_format($minAmount, 2));
            }
            if ($available < $amount) {
                throw new Exception('Insufficient available balance.');
            }

            $charge = round($amount * $chargePercent / 100, 2);
            $net = round($amount - $charge, 2);

            // Deduct from balance first, then bonus, then referral balance.
            $this->deductFromBalances($locked, $amount);

            $withdrawal = Withdrawal::create([
                'user_id' => $locked->id,
                'method' => $data['method'],
                'amount' => $amount,
                'charge' => $charge,
                'net_amount' => $net,
                'account_details' => $data['account_details'] ?? [],
                'status' => 'pending',
            ]);

            Transaction::create([
                'user_id' => $locked->id,
                'type' => 'withdrawal',
                'balance_type' => 'balance',
                'direction' => 'debit',
                'amount' => $amount,
                'balance_after' => $locked->availableBalance(),
                'description' => "Withdrawal request #{$withdrawal->withdrawal_id} via " . ucfirst($data['method']),
                'reference_type' => 'withdrawal',
                'reference_id' => $withdrawal->id,
                'status' => 'pending',
            ]);

            return $withdrawal;
        });
    }

    protected function deductFromBalances(User $user, float $amount): void
    {
        $remaining = $amount;
        foreach (['balance', 'bonus_balance', 'referral_balance'] as $column) {
            if ($remaining <= 0) {
                break;
            }
            $take = min((float) $user->{$column}, $remaining);
            if ($take > 0) {
                $user->{$column} = round((float) $user->{$column} - $take, 2);
                $remaining = round($remaining - $take, 2);
            }
        }
        $user->total_withdrawn += $amount;
        $user->save();
    }

    public function approveWithdrawal(Withdrawal $withdrawal, ?string $note = null): void
    {
        DB::transaction(function () use ($withdrawal, $note) {
            $locked = Withdrawal::where('id', $withdrawal->id)->lockForUpdate()->first();
            if ($locked->status !== 'pending') {
                throw new Exception('Withdrawal is not pending.');
            }

            $locked->status = 'approved';
            $locked->admin_note = $note;
            $locked->processed_at = now();
            $locked->save();

            Transaction::where('reference_type', 'withdrawal')
                ->where('reference_id', $locked->id)
                ->where('type', 'withdrawal')
                ->update(['status' => 'completed']);

            Notification::create([
                'user_id' => $locked->user_id,
                'title' => 'Withdrawal Approved',
                'message' => 'Your withdrawal request ' . $locked->withdrawal_id . ' has been approved and processed.',
                'type' => 'withdrawal',
                'link' => route('user.wallet'),
            ]);
        });
    }

    public function rejectWithdrawal(Withdrawal $withdrawal, string $reason): void
    {
        DB::transaction(function () use ($withdrawal, $reason) {
            $locked = Withdrawal::where('id', $withdrawal->id)->lockForUpdate()->first();
            if ($locked->status !== 'pending') {
                throw new Exception('Withdrawal is not pending.');
            }

            $user = User::where('id', $locked->user_id)->lockForUpdate()->first();

            $locked->status = 'rejected';
            $locked->admin_note = $reason;
            $locked->processed_at = now();
            $locked->save();

            // Refund to main balance
            $user->balance += (float) $locked->amount;
            $user->total_withdrawn = max(0, (float) $user->total_withdrawn - (float) $locked->amount);
            $user->save();

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal_refund',
                'balance_type' => 'balance',
                'direction' => 'credit',
                'amount' => (float) $locked->amount,
                'balance_after' => (float) $user->balance,
                'description' => 'Refund for rejected withdrawal ' . $locked->withdrawal_id . '. Reason: ' . $reason,
                'reference_type' => 'withdrawal',
                'reference_id' => $locked->id,
                'status' => 'completed',
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Withdrawal Rejected',
                'message' => 'Your withdrawal request ' . $locked->withdrawal_id . ' was rejected. Reason: ' . $reason,
                'type' => 'withdrawal',
                'link' => route('user.wallet'),
            ]);
        });
    }

    /**
     * Multi-level referral rewards when a referred user earns.
     */
    public function rewardReferrers(User $earner, float $amount): void
    {
        $levels = [1 => (float) setting('referral_level_1', 5), 2 => (float) setting('referral_level_2', 2), 3 => (float) setting('referral_level_3', 1)];
        $referredBy = $earner->referred_by;
        $level = 1;

        while ($referredBy && $level <= 3) {
            $referrer = User::where('id', $referredBy)->lockForUpdate()->first();
            if (!$referrer) {
                break;
            }

            $reward = round($amount * $levels[$level] / 100, 2);
            if ($reward > 0) {
                $referrer->referral_balance += $reward;
                $referrer->total_earned += $reward;
                $referrer->save();

                Referral::updateOrCreate(
                    ['user_id' => $referrer->id, 'referred_user_id' => $earner->id],
                    ['level' => $level, 'reward' => $reward, 'status' => 'paid']
                );

                Transaction::create([
                    'user_id' => $referrer->id,
                    'type' => 'referral_bonus',
                    'balance_type' => 'referral',
                    'direction' => 'credit',
                    'amount' => $reward,
                    'balance_after' => (float) $referrer->referral_balance,
                    'description' => 'Level ' . $level . ' referral commission from ' . $earner->name,
                    'status' => 'completed',
                ]);

                Notification::create([
                    'user_id' => $referrer->id,
                    'title' => 'Referral Bonus',
                    'message' => 'You earned ' . number_format($reward, 2) . ' level ' . $level . ' commission from ' . $earner->name . "'s earnings.",
                    'type' => 'bonus',
                ]);
            }

            $referredBy = $referrer->referred_by;
            $level++;
        }
    }

    /**
     * Pay a signup referral bonus when a new user registers via a referral code.
     */
    public function paySignupBonus(User $newUser): void
    {
        if (!$newUser->referred_by) {
            return;
        }
        DB::transaction(function () use ($newUser) {
            $referrer = User::where('id', $newUser->referred_by)->lockForUpdate()->first();
            if (!$referrer || $referrer->id === $newUser->id) {
                return;
            }

            $bonus = (float) setting('referral_signup_bonus', 2);
            if ($bonus <= 0) {
                return;
            }

            $referrer->referral_balance += $bonus;
            $referrer->total_earned += $bonus;
            $referrer->save();

            Referral::create([
                'user_id' => $referrer->id,
                'referred_user_id' => $newUser->id,
                'level' => 1,
                'reward' => $bonus,
                'status' => 'paid',
            ]);

            Transaction::create([
                'user_id' => $referrer->id,
                'type' => 'referral_bonus',
                'balance_type' => 'referral',
                'direction' => 'credit',
                'amount' => $bonus,
                'balance_after' => (float) $referrer->referral_balance,
                'description' => 'Signup bonus for referring ' . $newUser->name,
                'status' => 'completed',
            ]);

            Notification::create([
                'user_id' => $referrer->id,
                'title' => 'Referral Bonus',
                'message' => 'You earned ' . number_format($bonus, 2) . ' for referring ' . $newUser->name . '.',
                'type' => 'bonus',
            ]);
        });
    }

    /**
     * Charge a customer for a created task (budget + service fee).
     */
    public function payForTask(User $customer, Task $task): void
    {
        $this->debit($customer, (float) $task->total_cost, [
            'type' => 'task_cost',
            'balance_type' => 'balance',
            'description' => "Task payment for \"{$task->title}\" (budget " . number_format($task->budget, 2)
                . ' + service fee ' . number_format($task->service_fee, 2) . ')',
            'record' => true,
            'reference_type' => 'task',
            'reference_id' => $task->id,
        ]);
    }

    /**
     * Refund an unused task budget back to the customer wallet.
     */
    public function refundTask(User $customer, float $amount, Task $task, string $reason): void
    {
        $this->credit($customer, $amount, [
            'type' => 'task_refund',
            'balance_type' => 'balance',
            'description' => "Refund for \"{$task->title}\". {$reason}",
            'record' => true,
            'reference_type' => 'task',
            'reference_id' => $task->id,
        ]);

        Notification::create([
            'user_id' => $customer->id,
            'title' => 'Budget Refunded',
            'message' => number_format($amount, 2) . " was refunded to your wallet for \"{$task->title}\". {$reason}",
            'type' => 'withdrawal',
            'link' => route('customer.wallet'),
        ]);
    }

    /**
     * Ask a worker to resubmit their proof for a pending submission.
     */
    public function requestResubmission(TaskSubmission $submission, string $note): void
    {
        DB::transaction(function () use ($submission, $note) {
            $locked = TaskSubmission::where('id', $submission->id)->lockForUpdate()->first();
            if ($locked->status !== 'pending') {
                throw new Exception('Submission has already been processed.');
            }

            $task = Task::where('id', $locked->task_id)->first();
            $locked->status = 'resubmit';
            $locked->admin_note = $note;
            $locked->reviewed_at = now();
            $locked->save();

            Notification::create([
                'user_id' => $locked->user_id,
                'title' => 'Resubmission Requested',
                'message' => "Please resubmit your proof for \"{$task->title}\". Reason: {$note}",
                'type' => 'task',
                'link' => route('tasks.show', $task),
            ]);
        });
    }
}
