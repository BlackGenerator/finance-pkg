<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:51
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\Financing;
use Finance\FinanceTableMappings\TableFinancing;
use Finance\FinanceTableMappings\TableFinancingAccount;
use Finance\FinanceTableMappings\TableFinancingDetail;
use Finance\FinanceTableMappings\TableFinancingOrder;
use Finance\FinanceTrait\FinancingInto;
use Finance\FinanceTrait\FinancingPaymentCollection;
use Finance\Util\Date;

/**
 * Class Qualification
 * @package Finance\FinanceAbstract
 */
abstract class FinancingPre implements Financing
{
    use FinancingInto;
    use FinancingPaymentCollection;
    use TableFinancingDetail;
    use TableFinancing;
    use TableFinancingAccount;
    use TableFinancingOrder;

    public $financingModel;
    public $financingAccountModel;
    public $financingOrderModel;
    public $financingDetailModel;
    public $user_id;

    protected $input = [];
    protected $input_order_id = 'order_id';                            //客户/融资贷款详情表id
    protected $input_financing_id = 'financing_id';                   //进件id
    protected $input_amount   = 'amount';                               //融资/回款金额
    protected $input_interest = 'interest';                            //融资利息
    protected $input_financing_obj= 'financing_obj';                 //融资对象
    protected $input_financing_type = 'financing_type';              //融资方式
    protected $input_financing_date = 'financing_date';              //融资时间
    protected $input_financing_periods = 'financing_periods';       //融资期数
    protected $input_financing_proportion = 'financing_proportion';//融资比例
    protected $input_financing_remark = 'financing_remark';         //融资备注
    protected $date;                                                     //保存date类

    //初始化
    public function __construct(array $data)
    {
        $this->input = $data;
        $this->date = new Date();
    }
}