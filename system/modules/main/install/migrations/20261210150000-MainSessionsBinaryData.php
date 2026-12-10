<?php

use Phinx\Db\Adapter\MysqlAdapter;

class MainSessionsBinaryData extends CmfiveMigration
{
    public function up()
    {
        $this->changeColumnInTable('sessions', 'session_data', 'blob', ['limit' => MysqlAdapter::BLOB_MEDIUM, 'null' => true]);
    }

    public function down()
    {
        $this->changeColumnInTable('sessions', 'session_data', 'text', ['null' => true]);
    }

    public function description()
    {
        return "Stores session data as binary, as serialised sessions can hold bytes that are not valid text";
    }
}
