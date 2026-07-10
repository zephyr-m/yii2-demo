<?php

declare(strict_types=1);

use yii\db\Migration;

class m260710_045251_create_client_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%client}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'phone' => $this->string()->notNull()->unique(),
            'note' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'deleted_at' => $this->integer(),
        ], $this->tableOptions());
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%client}}');
    }

    private function tableOptions(): string|null
    {
        return $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB'
            : null;
    }
}
