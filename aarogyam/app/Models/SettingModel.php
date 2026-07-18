<?php
namespace App\Models;
use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table='settings'; protected $primaryKey='id';
    protected $allowedFields=['key','value','type','label','section'];
    protected $useTimestamps=true; protected $returnType='array';

    protected static ?array $cache = null;

    public function all(): array
    {
        if (self::$cache === null) {
            $rows = $this->findAll();
            self::$cache = [];
            foreach ($rows as $r) self::$cache[$r['key']] = $r['value'];
        }
        return self::$cache;
    }
    public function get(string $key, $default = ''): string
    {
        $all = $this->all();
        return $all[$key] ?? (string) $default;
    }
    public function put(string $key, $value): void
    {
        $existing = $this->where('key', $key)->first();
        if ($existing) $this->update($existing['id'], ['value' => (string)$value]);
        else $this->insert(['key'=>$key,'value'=>(string)$value,'type'=>'text','section'=>'custom']);
        self::$cache = null;
    }
    public function bySection(): array
    {
        $rows = $this->orderBy('section')->orderBy('id')->findAll();
        $out = [];
        foreach ($rows as $r) $out[$r['section']][] = $r;
        return $out;
    }
}
