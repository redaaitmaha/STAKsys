<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'logo',
        'brand_name',
        'brand_address',
        'brand_phone',
        'currency',
        'tax_id',
        'bank_details',
    ];

    /**
     * Absolute URL to the user's profile picture, falling back to a
     * generated initial avatar when none has been uploaded.
     */
    public function avatarUrl(): string
    {
        if ($this->avatar) {
            return asset('storage/avatars/'.$this->avatar);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=e85416&color=fff&size=120';
    }

    /**
     * Absolute URL to the studio logo, falling back to the generated
     * initial avatar when no logo has been uploaded.
     */
    public function logoUrl(): string
    {
        if ($this->logo) {
            return asset('storage/logos/'.$this->logo);
        }

        return $this->avatarUrl();
    }

    /**
     * Absolute filesystem path to the studio logo for embedding into
     * PDF documents, or null when none has been uploaded.
     */
    public function logoPath(): ?string
    {
        return $this->logo
            ? storage_path('app/public/logos/'.$this->logo)
            : null;
    }

    /**
     * Initials derived from the studio/brand name (max 2 letters),
     * used as the logo fallback on PDF invoices.
     */
    public function brandInitials(): string
    {
        $name = trim($this->brand_name ?: $this->name);

        $words = preg_split('/\s+/', $name) ?: [];

        $initials = '';

        foreach ($words as $word) {
            if ($word === '') {
                continue;
            }
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
            if (mb_strlen($initials) >= 2) {
                break;
            }
        }

        return $initials !== '' ? $initials : 'S';
    }

    /**
     * Account currency code (ISO 4217, e.g. MAD, USD) used on invoices.
     */
    public function currencyCode(): string
    {
        return strtoupper($this->currency ?: 'MAD');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
}
