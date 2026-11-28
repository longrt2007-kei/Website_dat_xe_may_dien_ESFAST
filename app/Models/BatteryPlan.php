<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class BatteryPlan extends Model
{
    public function getPlans(): array
    {
        $rows = $this->fetchAll("SELECT id, name, price, description, is_active FROM battery_plans ORDER BY price ASC");
        if ($rows) return $rows;
        return [
            ['id'=>1,'name'=>'Eco','price'=>199000,'description'=>'Di chuyển hằng ngày','is_active'=>1],
            ['id'=>2,'name'=>'Smart','price'=>349000,'description'=>'Cân bằng chi phí và tần suất','is_active'=>1],
            ['id'=>3,'name'=>'Pro','price'=>499000,'description'=>'Di chuyển nhiều, linh hoạt','is_active'=>1],
        ];
    }

    public function getLocations(): array
    {
        $rows = $this->fetchAll("SELECT id, name, district, is_active FROM battery_locations WHERE is_active = 1 ORDER BY name ASC");
        if ($rows) return $rows;
        return array_map(fn($name, $i) => ['id'=>$i+1,'name'=>$name,'district'=>'Hà Nội','is_active'=>1], [
            'Cầu Giấy','Nam Từ Liêm','Thanh Xuân','Hà Đông','Hoàng Mai','Đống Đa','Ba Đình','Long Biên','Gia Lâm','Đông Anh','Sóc Sơn','Hưng Yên','Bắc Ninh'
        ], range(0,12));
    }

    public function updatePlan(int $id, string $name, float $price, string $description, int $active): bool
    {
        return $this->execute("UPDATE battery_plans SET name=:name, price=:price, description=:description, is_active=:active WHERE id=:id", [
            'id'=>$id,'name'=>$name,'price'=>$price,'description'=>$description,'active'=>$active
        ]);
    }
}
