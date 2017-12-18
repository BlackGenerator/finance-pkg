<?php
/**
 * 客户还款类
 * User: Administrator
 * Date: 2017/11/28
 * Time: 17:35
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\Repayment;
use Finance\FinanceTrait\RepaymentCalculation;
use Finance\FinanceTrait\RepaymentCheck;
use Finance\FinanceTraitModel\RepaymentDetail;
use Finance\FinanceTraitModel\Table\TableOrder;
use Finance\Util\Date;
use Illuminate\Http\Request;
use Finance\FinanceTraitModel\Table\TableRepaymentAccount;
use Finance\FinanceTraitModel\Table\TableRepaymentDetail;

/**
 * Class RepaymentDetail
 * @package Finance\FinanceAbstractModel
 */
abstract class Repayments implements Repayment
{
    use TableRepaymentDetail;
    use RepaymentCheck;
    use RepaymentCalculation;
    use TableRepaymentAccount;
    use TableOrder;
    use TableContinue;
    use RepaymentDetail;

    public $orderModel;
    public $detailModel;
    public $accountModel;

    protected $input = [];                                      //上传数据
    protected $input_order_id          = 'order_id';         //订单id
    protected $input_client_id         = 'client_id';        //用户id
    protected $input_plan_id           = 'plan_id';           //方案id
    protected $input_principal         = 'principal';        //本金
    protected $input_interest           = 'interest';         //利息
    protected $input_overdue            = 'overdue';           //逾期费
    protected $input_overdueDay        = 'overdueDay';       //逾期天数
    protected $input_renege             = 'renege';            //违约费
    protected $input_rest               = 'rest';               //其他
    protected $input_date               = 'date';               //日期
    protected $input_comment            = 'comment';           //说明
    protected $input_reason             = 'reason';             //备注
    protected $input_current_nper      = 'current_nper';      //当前期数
    protected $input_commissionFee     = 'commissionFee';     //手续费
    protected $input_scareFee           = 'scareFee';          //下户费
    protected $input_ETCDeposit         = 'ETCDeposit';        //ETC押金
    protected $input_violationDeposit  = 'violationDeposit'; //违章押金
    protected $input_parkingFee         = 'parkingFee';        //停车费
    protected $input_continueNper       = 'continueNper';     //续贷期数
    protected $input_continueDate       = 'continueDate';     //续贷时间
    protected $date;                                              //保存时间计算类
    protected $order_mod;                                         //保存order模型
    protected $detail_mod;                                         //保存详情模型

    /*
     * @param array $input
     */
    public function __construct(array $input)
    {
        $this->input = $input;
        $this->date = new Date();
        $this->order_mod = $this->orderModel->findOrfail($input['order_id']);
        $this->detail_mod = $this->detailModel->where('order_id',$input['order_id'])->first();
    }
}