<?php

declare(strict_types=1);

use yii\db\Migration;

class m260710_045252_create_lead_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%lead}}', [
            'id' => $this->primaryKey(),
            'manager_id' => $this->integer(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'deleted_at' => $this->integer(),
        ], $this->tableOptions());

        $this->createIndex('idx-lead-manager_id', '{{%lead}}', 'manager_id');
        $this->addForeignKey('fk-lead-manager_id-user-id', '{{%lead}}', 'manager_id', '{{%user}}', 'id', 'SET NULL', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-lead-manager_id-user-id', '{{%lead}}');
        $this->dropTable('{{%lead}}');
    }

    private function tableOptions(): string|null
    {
        return $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB'
            : null;
    }
}
