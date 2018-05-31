<?php
/**
 * 客户还款类
 * User: Administrator
 * Date: 2017/11/28
 * Time: 17:35
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\Repayment;
use Finance\FinanceTableMappings\TableOrder;
use Finance\FinanceTableMappings\TableRepaymentAccount;
use Finance\FinanceTableMappings\TableRepaymentContinue;
use Finance\FinanceTableMappings\TableRepaymentContinueOrder;
use Finance\FinanceTableMappings\TableRepaymentDetail;
use Finance\FinanceTrait\FinanceAccountExec;
use Finance\FinanceTrait\FinanceDetailExec;
use Finance\FinanceTrait\LoanRepayment;
use Finance\FinanceTrait\RepaymentCalculation;
use Finance\FinanceTrait\RepaymentCheck;
use Finance\Util\Date;
use Illuminate\Http\Request;

/**
 * Class RepaymentDetail
 * @package Finance\FinanceAbstractModel
 */
abstract class Repayments implements Repayment
{
    use LoanRepayment;
    use RepaymentCheck;
    use RepaymentCalculation;
    use TableRepaymentAccount;
    use TableOrder;
    use TableRepaymentDetail;
    use TableRepaymentContinueOrder;
    use FinanceDetailExec;
    use FinanceAccountExec;

    public $orderModel;          //订单
    public $detailModel;        //流水
    public $accountModel;       //详情
    public $continueOrderModel;      //续贷
    public $order_mod;           //保存order模型
    public $account_mod;         //保存account模型
    public $user_id;              //保存当前操作人id

    protected $input = [];                                      //上传数据
    protected $input_order_id          = 'order_id';         //订单id
    protected $input_client_id         = 'client_id';        //用户id
    protected $input_plan_id           = 'plan_id';           //方案id
    protected $input_principal         = 'principal';        //本金
    protected $input_interest           = 'interest';         //利息
    protected $input_overdue            = 'overdue';           //逾期费
    protected $input_renege             = 'renege';            //违约费
    protected $input_rest               = 'rest';               //其他
    protected $input_date               = 'date';               //日期
    protected $input_comment            = 'comment';           //说明
    protected $input_reason             = 'reason';             //备注
    protected $input_commissionFee     = 'commissionFee';     //手续费
    protected $input_scareFee           = 'scareFee';          //下户费
    protected $input_ETCDeposit         = 'ETCDeposit';        //ETC押金
    protected $input_violationDeposit  = 'violationDeposit'; //违章押金
    protected $input_parkingFee         = 'parkingFee';        //停车费
    protected $input_continueNper       = 'continueNper';     //续贷期数
    protected $date;                                              //保存时间计算类
    protected $finance;                                           //保存融资计算financing类
    protected $repayment_detail_type;                                       //流水表的费用类型

    /*
     * @param array $input
     */
    public function __construct(array $input)
    {
        $this->input = $input;
        $this->date = new Date();
        $this->finance = new \Finance\Util\Repayment($this->date);
        $this->repayment_detail_type = '收入';
    }
}