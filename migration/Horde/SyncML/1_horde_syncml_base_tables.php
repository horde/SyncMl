<?php

class HordeSyncmlBaseTables extends Horde_Db_Migration_Base
{
    public function up()
    {
        if (!in_array('horde_syncml_map', $this->tables())) {
            $t = $this->createTable('horde_syncml_map', ['autoincrementKey' => false]);
            $t->column('syncml_syncpartner', 'string', ['limit' => 255, 'null' => false]);
            $t->column('syncml_db', 'string', ['limit' => 255, 'null' => false]);
            $t->column('syncml_uid', 'string', ['limit' => 255, 'null' => false]);
            $t->column('syncml_cuid', 'string', ['limit' => 255]);
            $t->column('syncml_suid', 'string', ['limit' => 255]);
            $t->column('syncml_timestamp', 'integer');
            $t->end();
            $this->addIndex('horde_syncml_map', ['syncml_syncpartner']);
            $this->addIndex('horde_syncml_map', ['syncml_db']);
            $this->addIndex('horde_syncml_map', ['syncml_uid']);
            $this->addIndex('horde_syncml_map', ['syncml_cuid']);
            $this->addIndex('horde_syncml_map', ['syncml_suid']);
        }
        if (!in_array('horde_syncml_anchors', $this->tables())) {
            $t = $this->createTable('horde_syncml_anchors', ['autoincrementKey' => false]);
            $t->column('syncml_syncpartner', 'string', ['limit' => 255, 'null' => false]);
            $t->column('syncml_db', 'string', ['limit' => 255, 'null' => false]);
            $t->column('syncml_uid', 'string', ['limit' => 255, 'null' => false]);
            $t->column('syncml_clientanchor', 'string', ['limit' => 255]);
            $t->column('syncml_serveranchor', 'string', ['limit' => 255]);
            $t->end();
            $this->addIndex('horde_syncml_anchors', ['syncml_syncpartner']);
            $this->addIndex('horde_syncml_anchors', ['syncml_db']);
            $this->addIndex('horde_syncml_anchors', ['syncml_uid']);
        }
    }

    public function down()
    {
        $this->dropTable('horde_syncml_anchors');
        $this->dropTable('horde_syncml_map');
    }
}
