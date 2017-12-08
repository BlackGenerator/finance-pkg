<?php
/**
 * 客户借款申请
 * User: Administrator
 * Date: 2017/11/29
 * Time: 10:23
 */

namespace Finance\FinanceAbstract;

//use Finance\FinanceAbstractModel\Base;
use Finance\FinanceInterface\LoanApply;
use Finance\FinanceTraitModel\LoanApplySave;
use Finance\FinanceTraitModel\LoanApplyCheckPlan;
use Finance\FinanceTraitModel\LoanApplyCheckInput;
use Finance\FinanceTraitModel\TablePlan;
use Finance\FinanceTraitModel\TableClient;
use Finance\FinanceTraitModel\TableOrder;
use Finance\FinanceTraitModel\TableClientStatus;

abstract class ClientLoanApply implements LoanApply
{
    use LoanApplySave;
    use LoanApplyCheckPlan;
    use LoanApplyCheckInput;
    use TablePlan;
    use TableClient;
    use TableOrder;
    use TableClientStatus;
    public $clientModel;     //借款方信息表(可以没有)
    public $serverPlan;       //服务方方案表
    public $clientStatus;    //借款方状态表
    public $clientOrder;    //借款方贷款信息表
    //上传数据字段
    protected $input_data                  = [];              //上传数据
    protected $input_user_id               = 'user_id';       //上传user_id字段
    protected $input_product_id            = 'product_id';    //交易编号id
    protected $input_plan_id               = 'plan_id';       //方案id
    protected $input_order_amount          = 'order_amount';   //贷款金额
    protected $input_order_interest        = 'order_interest '; //贷款利息
    protected $input_order_type            = 'order_type ';     //贷款类型
    protected $input_order_periods         = 'order_periods';   //贷款期数
    protected $input_order_date            = 'order_date';      //贷款时间
    protected $input_is_continue           = 'is_continue';    //是否续贷
    //贷款申请状态
    protected $LoanApplyStatus             = 'apply_sts';
    /**
     * ClientLoanApply constructor.
     * @param array $input
     * @return void
     */
    public function __construct(array $input)
    {
        $this->input_data       = $input;
    }







}