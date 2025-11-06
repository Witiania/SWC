<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Task $task)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage())
            ->subject('Новая задача для вас')
            ->greeting('Здравствуйте!')
            ->line('Для вас создана новая задача.')
            ->line('Проект ID: '.$this->task->project_id)
            ->line('Заголовок: '.$this->task->title)
            ->line('Статус: '.$this->task->status);

        if ($this->task->description) {
            $message->line('Описание: '.$this->task->description);
        }

        if ($this->task->due_date) {
            $message->line('Дата завершения: '.$this->task->due_date->toFormattedDateString());
        }

        if ($url = $this->task->getFirstMediaUrl('attachments')) {
            $message->action('Просмотреть вложение', $url);
        }

        return $message;
    }
}


