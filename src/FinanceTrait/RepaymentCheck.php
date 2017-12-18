<?php
/**
 * 保存并返回借款方贷款信息
 * User: Administrator
 * Date: 2017/12/5
 * Time: 16:47
 */
namespace Finance\FinanceTrait;

trait RepaymentCheck
{
    /**
     * @return bool
     * 判断当前期数是否已还清
     */
//    public function nperStatus()
//    {
//        $detail_res = $this->detailModel
//            ->where("$this->detail_field_order_id",$this->input[$this->input_order_id])
//            ->where("$this->detail_current_nper",$this->input[$this->current_nper])
//            ->get();
//        if($detail_res->first()){
//            return '当前期数已还清';
//        }
//    }

    /**
     * @param Request $request
     * @return mixed
     * 判断是否结清
     * 可以id或者直接调用返回信息
     */
    public function checkSettle()
    {
        $detail = $this->detailModel->where("$this->detail_field_order_id",$this->input[$this->input_order_id])->get();
        if($detail->first()){
            if($detail->first()->status == '2' || $detail->first()->status == '4'){
                return '当前用户已结清';
            }
        }
    }
}