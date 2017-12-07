<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/30
 * Time: 11:05
 */
namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Finance\FinanceAbstract\ClientLoanApply;
use App\Models\Plan;
use App\Models\CustomerOrder;
use App\Models\CustomerStatus;
use App\Models\Customer;

class HaiCustomerLoanApplyController extends BaseController
{
    protected $apply;  // 调用实现用户贷款申请抽象类
    public function __construct(Request $request)
    {
        // 设置父类model
        $this->apply = new class extends ClientLoanApply{
            public function __construct(Request $request)
            {
                parent::__construct($request->all());
            }
        };

        $this->apply->clientModel     = new Customer();
        $this->apply->serverPlan      = new Plan();
        $this->apply->clientStatus    = new CustomerStatus();
        $this->apply->clientOrder     = new CustomerOrder();
    }
    /**
     * 添加贷款记录
     * @param $request
     * @return mixed
     */
    public function insertCustomerOrder(Request $request)
    {

        if($this->apply->getClientLoanPlan($request->all()) === true){
            return response('添加成功','200',['content-type:text/html']);
        }
        return $this->response->error('添加失败','403');
    }


}