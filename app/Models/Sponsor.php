<?php

namespace App\Models;

use App\Concerns\HasPosition;
use Database\Factories\SponsorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'category', 'logo_path', 'website_url', 'is_visible'])]
class Sponsor extends Model
{
    /** @use HasFactory<SponsorFactory> */
    use HasFactory, HasPosition;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    /**
     * Get the public URL of the logo.
     */
    public function logoUrl(): ?string
    {
        return $this->logo_path
            ? Storage::disk(config('filesystems.media_disk'))->url($this->logo_path)
            : null;
    }
}
