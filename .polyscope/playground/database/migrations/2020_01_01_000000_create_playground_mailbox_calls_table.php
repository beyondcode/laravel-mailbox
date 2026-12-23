<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('playground_mailbox_calls', function (Blueprint $table) {
            $table->id();
            $table->string('mailbox');
            $table->string('message_id')->index();
            $table->json('parameters');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('playground_mailbox_calls');
    }
};
