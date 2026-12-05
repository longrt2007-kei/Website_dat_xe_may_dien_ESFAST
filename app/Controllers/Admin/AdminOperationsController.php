<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;

class AdminOperationsController extends Controller {
    public function __construct(){ AuthHelper::requireAdmin(); }

    public function index(){
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $page = strtolower(preg_replace('/\.html?$/i','',basename(rtrim($path,'/'))));
        if (!in_array($page,['banners','payments','reports','settings','test-rides','contacts','battery'],true)) $page='reports';

        $data=['pageTitle'=>'ESFAST Admin - '.ucfirst($page),'page'=>$page];
        if($page==='banners'){
            $data['banners']=$this->model('Banner')->getAll();
        } elseif($page==='payments'){
            $data['orders']=$this->model('Order')->getAllOrders();
        } elseif($page==='reports'){
            $o=$this->model('Order');
            $data['orders']=$o->getAllOrders();
            $data['revenue']=$o->getTotalRevenue();
        } elseif($page==='test-rides'){
            $data['testRides']=$this->model('TestRide')->getAll();
        } elseif($page==='settings'){
            $data['settings']=$this->model('SiteSetting')->getAll();
        } elseif($page==='contacts'){
            $data['contacts']=$this->model('Contact')->getAll();
        } elseif($page==='battery'){
            $battery=$this->model('BatteryPlan');
            $data['batteryPlans']=$battery->getPlans();
            $data['locations']=$battery->getLocations();
        }
        $this->view('admin/operations/'.$page,$data);
    }


    public function updateBatteryPlan($id=null): void {
        $this->verifyCsrfOrRedirect('admin/battery');
        $ok=$this->model('BatteryPlan')->updatePlan((int)$id,
            (string)$this->getPost('name',''),
            (float)$this->getPost('price',0),
            (string)$this->getPost('description',''),
            (int)$this->getPost('is_active',0)
        );
        Session::setFlash($ok?'success':'error',$ok?'Đã cập nhật gói pin.':'Không thể cập nhật gói pin.');
        $this->redirect('admin/battery');
    }

    public function updateTestRideStatus($id=null){
        $id=(int)$id;
        $status=(string)$this->getPost('status','pending');
        $this->model('TestRide')->updateStatus($id,$status);
        Session::setFlash('success','Đã cập nhật trạng thái đăng ký lái thử.');
        $this->redirect('admin/test-rides');
    }

    public function updateSetting(){
        if($this->isPost()){
            $this->model('SiteSetting')->upsert((string)$this->getPost('setting_key'),(string)$this->getPost('setting_value'));
            Session::setFlash('success','Đã lưu cài đặt.');
        }
        $this->redirect('admin/settings');
    }
}
