<?php
/**
 * 客户还款流水表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;

trait TableRepaymentDetail
{
    protected $detail_field_id                      = 'id';               //方案id
    protected $detail_field_status                  = 'status';          //还款状态
    protected $detail_field_current_nper           = 'current_nper';   //当期还款期数
    protected $detail_field_order_id                = 'order_id ';      //订单id
    protected $detail_field_client_id               = 'client_id';      //客户id
    protected $detail_field_user_id                  = 'user_id';        //操作人id

    /*向详情添加一条记录
     * param array $data
     * return bool
     */
    public function createDetail(array $data)
    {
        $detail_arr = array(
            "$this->detail_field_current_nper" => $data[$this->input_current_nper],   //当前还款期数
            "$this->detail_field_status"        => $data['status'],                     //还款状态
            "$this->detail_field_plan_id"       => $data[$this->input_plan_id],        //方案id
            "$this->detail_field_order_id"      => $data[$this->input_order_id],       //订单id
            "$this->detail_field_client_id"     => $data[$this->input_client_id],      //用户id
            "$this->detail_field_user_id"       => $this->user()->id,                    //操作人id
        );
        return $detail_res =$this->detailModel->create($detail_arr);
    }
}