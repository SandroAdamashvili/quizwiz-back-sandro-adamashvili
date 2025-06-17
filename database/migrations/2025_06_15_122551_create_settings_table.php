<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('label');
            $table->string('value');
            $table->string('type');

            $table->timestamps();
        });

        Setting::create([
            'key'   => 'contact_email',
            'label' => 'Email',
            'value' => 'quizwiz@gmail.com',
            'type'  => 'email',
        ]);

        Setting::create([
            'key'   => 'contact_phone',
            'label' => 'Tel',
            'value' => '+995 328989',
            'type'  => 'string',
        ]);

        Setting::create([
            'key'   => 'facebook_url',
            'label' => 'Facebook',
            'value' => 'https://www.facebook.com/',
            'type'  => 'url',
        ]);

        Setting::create([
            'key'   => 'linkedin_url',
            'label' => 'LinkedIn',
            'value' => 'https://www.linkedin.com/',
            'type'  => 'url',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
