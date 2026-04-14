<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sendPasswordResetNotification($token)
{
    $url = url(route('password.reset', [
        'token' => $token,
        'email' => $this->getEmailForPasswordReset(),
    ], false));

    $this->notify(new class($url) extends ResetPassword {
        protected $url;
        public function __construct($url) { $this->url = $url; }

        public function toMail($notifiable)
        {
            return (new MailMessage)
                ->subject('Atur Ulang Kata Sandi - Sistem Zakat') // Judul Email
                ->greeting('Halo, ' . $notifiable->name . '!') // Sapaan
                ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda.')
                ->action('Atur Ulang Kata Sandi', $this->url) // Tombol
                ->line('Link ini akan kedaluwarsa dalam 60 menit.')
                ->line('Jika Anda tidak merasa meminta ini, abaikan saja email ini.')
                ->salutation('Salam hangat, Admin '); // Penutup
        }
    });
}
}
