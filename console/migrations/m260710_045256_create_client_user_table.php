<?php

declare(strict_types=1);

use yii\db\Migration;

class m260710_045256_create_client_user_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%client_user}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer(),
            'login' => $this->string()->notNull()->unique(),
            'password_hash' => $this->string()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'deleted_at' => $this->integer(),
        ], $this->tableOptions());

        $this->createIndex('idx-client_user-client_id', '{{%client_user}}', 'client_id');
        $this->addForeignKey('fk-client_user-client_id-client-id', '{{%client_user}}', 'client_id', '{{%client}}', 'id', 'SET NULL', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-client_user-client_id-client-id', '{{%client_user}}');
        $this->dropTable('{{%client_user}}');
    }

    private function tableOptions(): string|null
    {
        return $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB'
            : null;
    }
}
