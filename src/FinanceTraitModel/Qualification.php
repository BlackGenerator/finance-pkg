<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceTraitModel;

trait Qualification
{
    /**
     * 获取客户方方资质要求
     * @param int key
     * @return mixed
     */
    public function clientQualificationRequire(int $key)
    {
        $result = $this->clientModel->findOrFail($key);
        if(!isEmpty($result)){
            return $result;
        }
        return false;
    }

    /**
     * 获取服务方资质要求
     * @param int key
     * @return mixed
     */
    public function serverQualificationRequire(int $key)
    {
        $result = $this->serverModel->findOrFail($key);
        if(!isEmpty($result)){
            return $result;
        }
        return false;
    }

    /**
     * 检查资质
     * @param int $key
     * @param string $status
     * @return mixed
     */
    public function checkQualification(int $key,string $status)
    {
        $result = $this->clientModel->where('id',$key)->update('status',$status);
        if($result){
            return true;
        }
        return false;
        // $client_result = $this->clientQualificationRequire($client_key);
        // $server_result = $this->serverQualificationRequire($server_key);
        // if(!($client_result->isEmpty() && $client_result->isEmpty())){
        //     $i =1;
        //     while ($i < count($client_result)-5 && $i < count($server_result)-4) {
        //         if($client_result[$i] < $server_result[$i]){
        //                 return false;
        //         }
        //         $i++;
        //     }
        //     $result = $this->clientModel->where('id',$client_key)->update('status','1');
        //     if($result) {
        //         return true;
        //     }
        //     return false;
        // }
        // return false;
    }

    /**
     * 获取检查结果
     * @param int $key
     * @return mixed
     */
    public function checkResult(int $key)
    {
        $result = $this->clientModel->select('status')->findOrFail($key);
        if(!$result->isEmpty()){
            if($result->status == '2'){
                return '审核通过';
            }elseif ($result->status == '1'){
                return '审核失败';
            }else{
                return '正在审核中...';
            }
        }
        return false;
    }
}