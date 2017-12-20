<?php
/**
 * 客户当前账户详情表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;
use App\Models\RepaymentDetail;
trait TableRepaymentDetail
{
    protected $detail_id                 = 'id';         //方案id
    protected $detail_type               = 'type';      //还款类型
    protected $detail_current_periods    = 'current_periods';  //当前期数
    protected $detail_money              = 'money';     //金额
    protected $detail_comment            = 'comment';    //说明
    protected $detail_reason             = 'money_reason';     //备注
    protected $detail_date               = 'money_date';        //用户还款时间
    protected $detail_client_id          = 'client_id'; //用户id
    protected $detail_user_id            = 'create_user';   //操作人id
    protected $detail_create_date        = 'create_date';   //操作时间

    /**
     * return bool
     * 向流水表添加一条还款本金记录
     */
    public function detailPrincipal()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_principal];
        $detailModel[$this->detail_comment] = '还款本金';
        $detailModel[$this->detail_reason]  = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条还款利息记录
     */
    public function detailInterest()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_interest];
        $detailModel[$this->detail_comment] = '还款利息';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条手续费记录
     */
    public function detailCommissionFee()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_commissionFee];
        $detailModel[$this->detail_comment] = '手续费';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条下户费记录
     */
    public function detailScareFee()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_scareFee];
        $detailModel[$this->detail_comment] = '下户费';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条ETC押金记录
     */
    public function detailETCDeposit()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_ETCDeposit];
        $detailModel[$this->detail_comment] = 'ETC押金';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条违章押金记录
     */
    public function detailViolationDeposit()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_violationDeposit];
        $detailModel[$this->detail_comment] = '违章押金';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条停车费记录
     */
    public function detailParkingFee()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_parkingFee];
        $detailModel[$this->detail_comment] = '停车费';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条其他费用记录
     */
    public function detailRest()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_rest];
        $detailModel[$this->detail_comment] = '其他费用';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条逾期费用记录
     */
    public function detailOverdue()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_overdue];
        $detailModel[$this->detail_comment] = '逾期费用';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条违约费用记录
     */
    public function detailRenege()
    {
        $data = $this->input;
        $detailModel = new RepaymentDetail();
        $detailModel[$this->detail_type] = '收入';
        $detailModel[$this->detail_money] = $data[$this->input_renege];
        $detailModel[$this->detail_comment] = '违约费用';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_client_id] = $data[$this->input_client_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_user_id] = $this->user_id;
        $detailModel[$this->detail_create_date] = time();
        return $detailModel->save();
    }
}