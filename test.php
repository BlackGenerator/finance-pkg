<?php
    class test{
        public function EqualPrincipal($money,$interest,$nper)
        {
            //等本等息
            for($i=0;$i<=$nper;$i++){
                if($i == 0){
                    $array[$i]['should_interest'] = $money * $interest / 100;                 //应还利息
                    $array[$i]['should_money'] = 0 * $money;                                  //应还本金
                    $array[$i]['actual_interest'] = $money * $interest / 100;                //实际还息
                    $array[$i]['surplus_principal'] = $money-(0*$money);                     //剩余本金
                    $array[$i]['rental'] = ($money * $interest / 100) + (0 * $money);          //应还总额
                }elseif($i == 1){
                    $array[$i]['should_interest'] = $money * $interest / 100;                                               //应还利息
                    $array[$i]['should_money'] = $money-intval($money/$nper)*($nper-1);                                      //应还本金
                    $array[$i]['actual_interest'] = $money * $interest / 100;                                               //实际还息
                    $array[$i]['surplus_principal'] = $money-($money-intval($money/$nper)*($nper-1));                       //剩余本金
                    $array[$i]['rental'] = ($money * $interest / 100) + ($money-intval($money/$nper)*($nper-1));              //应还总额
                }elseif($i == $nper){
                    $array[$i]['should_interest'] = 0;                                                                                                         //应还利息
                    $array[$i]['should_money'] = intval($money-$money/$nper*($nper-1));                                                                         //应还本金
                    $array[$i]['actual_interest'] = 0;                                                                                                         //实际还息
                    $array[$i]['surplus_principal'] = $money-($money-intval($money/$nper)*($nper-1))-intval($money-$money/$nper*($nper-1))*($i-1);             //剩余本金
                    $array[$i]['rental'] = intval($money-$money/$nper*($nper-1));                                                                                //应还总额
                }else{
                    $array[$i]['should_interest'] = $money * $interest / 100;                                                                                  //应还利息
                    $array[$i]['should_money'] = intval($money-$money/$nper*($nper-1));                                                                        //应还本金
                    $array[$i]['actual_interest'] = $money * $interest / 100;                                                                                 //实际还息
                    $array[$i]['surplus_principal'] = $money-(($money-intval($money/$nper)*($nper-1)))-intval($money-$money/$nper*($nper-1))*($i-1);          //剩余本金
                    $array[$i]['rental'] = ($money * $interest / 100) + (intval($money-$money/$nper*($nper-1)));                                                //应还总额
                }
            }
            return $array;
        }

        public function BeforeInterest($money,$interest,$nper)
        {
            //先息后本
            for($i=0;$i<=$nper;$i++){
                if($i == 0){
                    $array[$i]['should_interest'] = $money * $interest / 100;                 //应还利息
                    $array[$i]['should_money'] = 0;                                           //应还本金
                    $array[$i]['actual_interest'] = $money * $interest / 100;                //实际还息
                    $array[$i]['surplus_principal'] = $money;                                //剩余本金
                    $array[$i]['rental'] = $money * $interest / 100;                           //应还总额
                }elseif($i == $nper){
                    $array[$i]['should_interest'] = 0;                                       //应还利息
                    $array[$i]['should_money'] = $money;                                      //应还本金
                    $array[$i]['actual_interest'] = 0;                                       //实际还息
                    $array[$i]['surplus_principal'] = 0;                                     //剩余本金
                    $array[$i]['rental'] = $money;                                             //应还总额
                }else{
                    $array[$i]['should_interest'] = $money * $interest / 100;                 //应还利息
                    $array[$i]['should_money'] = 0;                                           //应还本金
                    $array[$i]['actual_interest'] = $money * $interest / 100;                //实际还息
                    $array[$i]['surplus_principal'] = $money;                                //剩余本金
                    $array[$i]['rental'] = $money * $interest / 100;                           //应还总额
                }
            }
            return $array;
        }

        public function EqualLimit($money,$interest,$nper)
        {
            $arr = $this->rand($nper);
            //等额本息
            for($i=0;$i<=$nper;$i++){
                if($i == 0){
                    $array[$i]['should_interest'] = $money * $interest / 100;                //应还利息
                    $array[$i]['should_money'] = 0;                                           //应还本金
                    $array[$i]['actual_interest'] = $money * $interest / 100;                //实际还息
                    $array[$i]['surplus_principal'] = $money;                                //剩余本金
                    $array[$i]['rental'] = $money * $interest / 100;                           //应还总额
                }elseif($i == $nper){
                    $array[$i]['should_interest'] = $money * $interest / 100;                //应还利息
                    $array[$i]['should_money'] = $money*$arr[$i-1]/100;                       //应还本金
                    $array[$i]['actual_interest'] = $money * $interest / 100;                //实际还息
                    $array[$i]['surplus_principal'] = 0;                                     //剩余本金
                    $array[$i]['rental'] = $money * $interest / 100 + $money*$arr[$i-1]/100;   //应还总额
                }else{
                    $array[$i]['should_interest'] = $money * $interest / 100;                //应还利息
                    $array[$i]['should_money'] = $money*$arr[$i-1]/100;                       //应还本金
                    $array[$i]['actual_interest'] = $money * $interest / 100;                //实际还息
                    $res = $this->money($arr,$i);
                    $array[$i]['surplus_principal'] = $money - $money*$res/100;              //剩余本金
                    $array[$i]['rental'] = $money * $interest / 100 + $money*$arr[$i-1]/100;   //应还总额
                }
            }
            return $array;
        }

        public function rand($nper)
        {
            for($x=0;$x<$nper;$x++){
                $arr[$x] =rand(1,50);
            }
            $res = 0;
            for($y=0;$y<count($arr);$y++){
                $res += $arr[$y];
            }
            if($res != 100){
                return $this->rand($nper);
            }else{
                return $arr;
            }
        }
        public function money($arr,$i)
        {
            $res = 0;
            for($z=0;$z<$i;$z++){
                $res += $arr[$z];
            }
            return $res;
        }
    }