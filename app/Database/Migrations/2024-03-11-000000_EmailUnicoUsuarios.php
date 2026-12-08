<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Garante no banco que dois usuários não tenham o mesmo e-mail.
 * Se já houver e-mails repetidos na tabela, remova as duplicatas antes de rodar.
 */
class EmailUnicoUsuarios extends Migration
{
    public function up()
    {
        $this->forge->addUniqueKey('email', 'usuarios_email_unique');
        $this->forge->processIndexes('usuarios');
    }

    public function down()
    {
        $this->forge->dropKey('usuarios', 'usuarios_email_unique', false);
    }
}
