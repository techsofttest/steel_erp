<?php

namespace App\Controllers\Crm;

use App\Controllers\BaseController;


class WorkProgress extends BaseController
{
    
    



    //view page
    public function index()
    {   
        $data['customer_creation'] = $this->common_model->FetchAllOrder('crm_customer_creation','cc_id','desc');

        $data['products_data'] = $this->common_model->FetchAllOrder('crm_products','product_id','desc');

        $data['sales_executive_data'] = $this->common_model->FetchAllOrder('executives_sales_executive','se_id','desc');
        
        $data['content'] = view('crm/work-progress',$data);

        return view('crm/report-module',$data);

    }


    //customer droupdrown
    public function FetchTypes()
    {

        $page= !empty($_GET['page']) ? $_GET['page'] : 0;
        $term = !empty($_GET['term']) ? $_GET['term'] : "";
        $resultCount = 10;
        $end = ($page - 1) * $resultCount;       
        $start = $end + $resultCount;
      
        //$data['result'] = $this->common_model->FetchAllLimit('crm_customer_creation','cc_customer_name','asc',$term,$start,$end);
        
        $joins = array(
            array(
                'table' => 'crm_customer_creation',
                'pk'    => 'cc_id',
                'fk'    => 'qd_customer',
            ),
           

        );
      
        $data['result'] = $this->common_model->ReportFetchLimit('crm_quotation_details','qd_customer','asc',$term,$start,$end,$joins,'qd_customer');
    
        $data['total_count'] =count($data['result']);

        return json_encode($data);

    }


    //fetch executive by customer
    public function FetchData()
    {
        //fetch executive
        $cond = array('qd_customer'=>$this->request->getPost('ID'));

        $joins = array(
            array(
                'table' => 'executives_sales_executive',
                'pk'    => 'se_id',
                'fk'    => 'qd_sales_executive',
            ),
           

        );


        $quotation_details = $this->common_model->FetchWhereUniqueJoin('crm_quotation_details',$cond,$joins,'se_id');
       

        $data['quot_det'] = "<option value='' selected disabled>Select Sales Executive</option>"; 

        foreach($quotation_details as $quot_det)
        {
            $data['quot_det'] .='<option value='.$quot_det->se_id.'>'.$quot_det->se_name.'</option>';
            
        }


        //fetch product

        $product_data = $this->common_model->FetchProductByCustomer('crm_quotation_details',$this->request->getPost('ID'));
        
        
       
        $data['quot_prod'] = "<option value='' selected> Select Product</option>";
        $uniqueProductIds = []; // Array to store unique product IDs

        foreach ($product_data as $prod_data) {
            // Check if product_details array is not empty
            if (!empty($prod_data->product_details)) {
                foreach ($prod_data->product_details as $product_detail) {
                    // Check if the product ID is not already processed
                    if (!in_array($product_detail->product_id, $uniqueProductIds)) {
                        // Add the product ID to the array of unique IDs
                        $uniqueProductIds[] = $product_detail->product_id;
                        // Add the option for this product to the dropdown
                        $option_value = $product_detail->product_id;
                        $option_text = $product_detail->product_details;
                        $data['quot_prod'] .= '<option value="' . $option_value . '">' . $option_text . '</option>';
                    }
                }
            } else {
                $data['quot_prod'] .= '<option value="">No Product Details Available</option>';
            }
        }




        echo json_encode($data);


    }


    //fetch data
    public function GetData()
    {
       
        if(!empty($_GET["form_date"]))
        {
            $from_date = $_GET["form_date"];
        }
        else
        {
            $from_date = "";
        }

        if(!empty($_GET["to_date"]))
        {
            $to_date = $_GET["to_date"];
        }
        else
        {
            $to_date = "";
        }

        if(!empty($_GET["customer"]))
        {
            $data1 = $_GET["customer"];
        }
        else
        {
            $data1 = "";
        }

        if(!empty($_GET["sales_order"]))
        {
            $data2 = $_GET["sales_order"];
        }
        else
        {
            $data2 = "";
        }


        if(!empty($_GET["sales_executive"]))
        {
            $data3 = $_GET["sales_executive"];
        }
        else
        {
            $data3 = "";
        }


        $joins = array(
            array(
                'table' => 'crm_customer_creation',
                'pk'    => 'cc_id',
                'fk'    => 'so_customer',
            ),
            array(
                'table' => 'executives_sales_executive',
                'pk'    => 'se_id',
                'fk'    => 'so_sales_executive',
            ),
        );

        
        //$data['sales_orders'] = $this->crm_modal->job_profitability($from_date,'',$to_date,'so_date',$data1,'so_customer',$data2,'so_reffer_no',$data3,'so_sales_executive');  
         
        $data['sales_orders'] = $this->crm_modal->job_summery('','',$to_date,'so_date',$data1,'so_customer',$data2,'so_reffer_no',$data3,'so_sales_executive'); 
        
       // print_r($data['sales_orders']); exit();

        if(!empty($from_date))
        {
            $data['from_dates'] = date('d-M-Y',strtotime($from_date));
        }
        else
        {
            $data['from_dates'] ="";
        } 
        

        if(!empty($to_date))
        {
            $data['to_dates'] = date('d-M-Y',strtotime($to_date));
        }
        else
        {
            $data['to_dates'] = "";
        }

        if(!empty($_POST['pdf']) || (isset($_GET['action']) && $_GET['action'] == "Print"))
        {
           $this->Pdf($data['sales_orders'],$data['from_dates'],$data['to_dates']);
        }
        

        $data['customer_creation'] = $this->common_model->FetchAllOrder('crm_customer_creation','cc_id','desc');

        $data['sales_orders_data'] = $this->common_model->FetchAllOrder('crm_sales_orders','so_id','desc');

        $data['sales_executive']   = $this->common_model->FetchAllOrder('executives_sales_executive','se_id','desc');
       
        $data['content'] = view('crm/work-progress',$data);

      

        return view('crm/report-module-search',$data);
        
    }



    public function Pdf($work_progress, $from_date = '', $to_date = '')
    {
        $pdf_data = "";
        $total_revenue = 0;
        $expenses_total = 0;

        if (!empty($work_progress)) {
            foreach ($work_progress as $sales_order) {
                /* ================= INVOICE ================= */
                $single_cash = 0;
                $single_credit = 0;

                if (!empty($sales_order->cash_invoice)) {
                    foreach ($sales_order->cash_invoice as $cash_inv) {
                        $single_cash += (float)$cash_inv->ci_total_amount;
                    }
                }

                if (!empty($sales_order->credit_invoice)) {
                    foreach ($sales_order->credit_invoice as $credit_inv) {
                        $single_credit += (float)$credit_inv->cci_total_amount;
                    }
                }

                $row_revenue = $single_cash + $single_credit;

                /* ================= EXPENSE ================= */
                $expenses1 = $expenses2 = $expenses3 = $expenses4 = $expenses5 = 0;

                if (!empty($sales_order->purchase_vouchers)) {
                    foreach ($sales_order->purchase_vouchers as $pur_vouch) {
                        $expenses1 += (float)$pur_vouch->pvp_amount;
                    }
                }

                if (!empty($sales_order->purchase_return_prod)) {
                    foreach ($sales_order->purchase_return_prod as $pv_prod) {
                        $expenses2 += (float)$pv_prod->prp_amount;
                    }
                }

                if (!empty($sales_order->petty_cash)) {
                    foreach ($sales_order->petty_cash as $p_cash) {
                        $expenses3 += (float)$p_cash->pci_amount;
                    }
                }

                if (!empty($sales_order->journal_voucher)) {
                    foreach ($sales_order->journal_voucher as $jour_vouch) {
                        if (!empty($jour_vouch->ji_debit)) {
                            $expenses4 += (float)$jour_vouch->ji_debit;
                        }
                        if (!empty($jour_vouch->ji_credit)) {
                            $expenses5 += (float)$jour_vouch->ji_credit;
                        }
                    }
                }

                $expenses = ($expenses1 + $expenses3 + $expenses4 + $expenses5) - $expenses2;

                $sales_order_value = (float)$sales_order->so_amount_total;

                /* HIDE CONDITIONS (match view) */
                if ($expenses <= 0 || $row_revenue > ($sales_order_value * 0.5)) {
                    continue;
                }

                /* TOTALS ONLY FOR VISIBLE ROWS */
                $total_revenue  += $row_revenue;
                $expenses_total += $expenses;

                $new_date = !empty($sales_order->so_date) ? date('d-M-Y', strtotime($sales_order->so_date)) : '';
                $so_ref   = htmlspecialchars((string)($sales_order->so_reffer_no ?? ''), ENT_QUOTES, 'UTF-8');
                $cust     = htmlspecialchars((string)($sales_order->cc_customer_name ?? ''), ENT_QUOTES, 'UTF-8');
                $lpo      = htmlspecialchars((string)($sales_order->so_lpo ?? ''), ENT_QUOTES, 'UTF-8');
                $exec     = htmlspecialchars((string)($sales_order->se_name ?? ''), ENT_QUOTES, 'UTF-8');

                $pdf_data .= "<tr>
                                <td width='80px' align='center'>{$new_date}</td>
                                <td width='100px' align='center'>{$so_ref}</td>
                                <td width='220px' align='left'>{$cust}</td>
                                <td width='100px' align='center'>{$lpo}</td>
                                <td width='100px' align='center'>{$exec}</td>
                                <td width='100px' align='right'>" . format_currency($sales_order_value) . "</td>
                                <td width='100px' align='right'>" . format_currency($row_revenue) . "</td>
                                <td width='100px' align='right'>" . format_currency($expenses) . "</td>
                            </tr>";
            }
        }

        if ($pdf_data === "") {
            $pdf_data = "<tr><td colspan='8' align='center'>No Data Found !!</td></tr>";
        }

        if (!empty($from_date) && !empty($to_date)) {
            $dates = $from_date . " to " . $to_date;
        } elseif (!empty($to_date)) {
            $dates = "As on " . $to_date;
        } elseif (!empty($from_date)) {
            $dates = $from_date;
        } else {
            $dates = "";
        }

        $title = "Work_In_Progress";

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'Letter-L',
            'default_font_size' => 9,
            'margin_left' => 5,
            'margin_right' => 5,
            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/fonts'
            ]),
            'fontdata' => $fontData + [
                'bentonsans' => [
                    'R' => 'OpenSans-Regular.ttf',
                    'B' => 'OpenSans-Bold.ttf',
                ],
            ],
            'default_font' => 'bentonsans'
        ]);

        $mpdf->SetTitle('Work In Progress');

        $periodHtml = !empty($dates) ? 'Period : ' . htmlspecialchars($dates, ENT_QUOTES, 'UTF-8') : '';

        $html = '
            <style>
            th, td {
                padding-top: 10px;
                padding-bottom: 10px;
                padding-left: 5px;
                padding-right: 5px;
                font-size: 12px;
            }
            p {
                font-size: 12px;
            }
            .dec_width {
                width: 30%;
            }
            .disc_color {
                color: red;
            }
            </style>

            <table>
                <tr>
                    <td>
                        <h3>Al Fuzail Engineering Services WLL</h3>
                        <div><p class="paragraph-spacing">Tel : +974 4460 4254, Fax : 4029 8994, email : engineering@alfuzailgroup.com</p></div>
                        <p>Post Box : 201978, Gate : 248, Street : 24, Industrial Area, Doha - Qatar</p>
                    </td>
                </tr>
            </table>

            <table width="100%" style="margin-top:10px;">
                <tr width="100%">
                    <td>' . $periodHtml . '</td>
                    <td align="right"><h3>Work In Progress</h3></td>
                </tr>
            </table>

            <table width="100%" style="margin-top:2px;border-collapse: collapse; border-spacing: 0;border-top:2px solid;">
                <tr>
                    <th align="center" width="80px" style="border-bottom: 2px solid">Date</th>
                    <th align="center" width="100px" style="border-bottom: 2px solid">Sales Order Ref</th>
                    <th align="left" width="220px" style="border-bottom: 2px solid">Customer Name</th>
                    <th align="center" width="100px" style="border-bottom: 2px solid">LPO Ref</th>
                    <th align="center" width="100px" style="border-bottom: 2px solid">Sales Executive</th>
                    <th align="right" width="100px" style="border-bottom: 2px solid">Sales Order Value</th>
                    <th align="right" width="100px" style="border-bottom: 2px solid">Revenue</th>
                    <th align="right" width="100px" style="border-bottom: 2px solid">Expenses</th>
                </tr>

                ' . $pdf_data . '

                <tr>
                    <td style="border-top: 2px solid;" width="80px"><b>Total</b></td>
                    <td style="border-top: 2px solid;" colspan="5"></td>
                    <td style="border-top: 2px solid;" align="right" width="100px"><b>' . format_currency($total_revenue) . '</b></td>
                    <td style="border-top: 2px solid;" align="right" width="100px"><b>' . format_currency($expenses_total) . '</b></td>
                </tr>
            </table>
        ';

        $mpdf->WriteHTML($html);

        if (ob_get_length()) {
            ob_clean();
        }

        $this->response->setHeader('Content-Type', 'application/pdf');
        $mpdf->Output($title . '.pdf', \Mpdf\Output\Destination::INLINE);

        exit();
    }





}