<?php
/**
 * 融资还款抽象类
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/14
 * Time: 15:24
 */
namespace Finance\FinanceAbstract;
//接口
use Finance\FinanceInterface\FinancingRepayment as InterfaceFinancingRepayment;
//表字段映射文件
use Finance\FinanceTableMappings\TableFinancingApply;
use Finance\FinanceTableMappings\TableFinancingDetail;
use Finance\FinanceTableMappings\TableFinancingRepayment;
//trait
use Finance\FinanceTrait\FinancingRepaymentCalculation;
use Finance\FinanceTrait\FinancingRepaymentCheck;
use Finance\FinanceTrait\FinancingRepaymentDetail;
use Finance\Util\Date;

/**
 * 融资申请->回款(生成融资详情数据)->第零期融资收费->融资还款
 * Class FinancingRepayment
 * @package Finance\FinanceAbstract
 */
class FinancingRepayment implements InterfaceFinancingRepayment
{
    use FinancingRepaymentCalculation;
    use FinancingRepaymentCheck;
    use FinancingRepaymentDetail;
    use TableFinancingApply;
    use TableFinancingDetail;
    use TableFinancingRepayment;

    public $orderModel;             //客户订单
    public $financingModel;         //进件表
    public $financingOrderModel;    //进件表
    public $detailModel;            //融资流水
    public $accountModel;           //融资订单详情
    public $continueOrderModel;     //融资续贷
    public $order_mod;              //保存order模型
    public $account_mod;            //保存account模型
    public $user_id;                //保存当前操作人id
    //
    protected $input_data                   = [];                           //当前上传数据
    protected $input_user_id                = 'user_id';                    //上传user_Id
    protected $input_order_id               = 'order_id';                   //上传用户贷款id
    //杂项收费
    protected $input_charge_premium         = 'premium';                    //额外收费
    protected $input_charge_passageway      = 'passageway';                 //通道费
    protected $input_charge_Margin          = 'margin';                     //保证金
    //还款
    protected $input_principal              = 'principal';                  //本金
    protected $input_interest               = 'interest';                   //利息
    protected $input_overdue                = 'overdue';                    //逾期费用
    protected $input_contract               = 'contract';                   //违约费用
    protected $input_money_total            = 'total';                      //当期总提交费用
    protected $input_date                   = 'date';                       //时间
    protected $input_programme              = 'programme';                  //还款方案
    //续贷
    protected $input_continue_secTotal      = 'secTotal';                   //续贷本金
    protected $input_continue_secPeriods    = 'secPeriods';                 //续贷期数
    //结清再贷,贷款表单
    protected $input_again_amount           = 'amount';                     //本金
    protected $input_again_periods          = 'periods';                    //期数
    protected $input_again_interest         = 'interest';                   //利息
    protected $input_again_date             = 'date';                       //时间
    protected $input_again_plan_id          = 'plan_id';                    //还款方案
    //当前还款表查询结果
    protected $detail_current_data          = [];                           //当前financing_id查询数据
     /**
     * 初始化数据
     * FinancingRepayment constructor.
     * @param array $input
     */
    public function __construct(array $input)
    {
        $this->input_data = $input;
        $this->date = new Date();

    }
    /**
     * 保留方法
     * @return mixed
     */
    public function fill()
    {
        // TODO: Implement fill() method.
    }
}