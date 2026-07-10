<?php

declare(strict_types=1);

use yii\db\Migration;

class m260710_180618_add_status_to_lead_table extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%lead}}', 'status', $this->integer()->notNull()->defaultValue(0)->after('manager_id'));
        $this->createIndex('idx-lead-status', '{{%lead}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropIndex('idx-lead-status', '{{%lead}}');
        $this->dropColumn('{{%lead}}', 'status');
    }
}
