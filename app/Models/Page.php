<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class Page extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'pages';

    protected array $fillable = ['name', 'slug', 'title', 'meta_description'];

    public function sections()
    {
        $db = \App\Core\Application::getInstance()->container()->get('db')->getPdo();
        $stmt = $db->prepare("SELECT * FROM page_sections WHERE page_id = ? ORDER BY display_order ASC");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }
}
