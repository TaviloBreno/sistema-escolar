<?php

namespace App\Models\Basic;

use CodeIgniter\Model;

abstract class AppModel extends Model
{
    public function __construct()
    {
        parent::__construct();

        $this->setSQLMode();
    }

    protected function setSQLMode(): void
    {
        $this->db->simpleQuery("SET session sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
    }

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = false;

    protected function scapeData(array $data): array
    {
        return esc($data);
    }

    protected function setCode(array $data) : array
    {
        if(!isset($data['data'])){
            return $data;
        }

        do{
            $length = 10;
            $characters = '0123456789';
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[mt_rand(0, strlen($characters) - 1)];
            }
        }while($this->where('code', $code)->first());

        $data['data']['code'] = $code;

        return $data;
    }
}
