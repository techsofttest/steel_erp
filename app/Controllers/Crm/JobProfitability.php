<?php

namespace App\Controllers\Crm;

use App\Controllers\BaseController;


class JobProfitability extends BaseController
{
    
    



    //view page
    public function index()
    {   
        $data['customer_creation'] = $this->common_model->FetchAllOrder('crm_customer_creation','cc_id','desc');

        $data['sales_orders_data'] = $this->common_model->FetchAllOrder('crm_sales_orders','so_id','desc');

        $data['sales_executive'] = $this->common_model->FetchAllOrder('executives_sales_executive','se_id','desc');
        
        $data['content'] = view('crm/job_profitability',$data);

        return view('crm/report-module',$data);

    }


    //customer droupdrown
    /*public function FetchTypes()
    {

        $page= !empty($_GET['page']) ? $_GET['page'] : 0;
        $term = !empty($_GET['term']) ? $_GET['term'] : "";
        $resultCount = 10;
        $end = ($page - 1) * $resultCount;       
        $start = $end + $resultCount;
      
        
        $joins = array(
            array(
                'table' => 'crm_customer_creation',
                'pk'    => 'cc_id',
                'fk'    => 'so_customer',
            ),
           

        );
        
        $data['result'] = $this->common_model->ReportFetchLimit('crm_sales_orders','so_customer','asc',$term,$start,$end,$joins);
 
        $data['total_count'] =count($data['result']);

        return json_encode($data);

    }*/

    public function FetchTypes()
    {

        $page= !empty($_GET['page']) ? $_GET['page'] : 0;
        $term = !empty($_GET['term']) ? $_GET['term'] : "";
        $resultCount = 10;
        $end = ($page - 1) * $resultCount;       
        $start = $end + $resultCount;

        $joins = array(

            /*array(
                'table' => 'crm_customer_creation',
                'pk'    => 'cc_id',
                'fk'    => 'so_customer',
            ),*/
           

        );
      
        //$data['result'] = $this->common_model->ReportFetchLimit('crm_customer_creation','cc_id','asc',$term,$start,$end,$joins,'cc_customer_name');

        $data['result'] = $this->common_model->FetchAllLimit('crm_customer_creation','cc_customer_name','asc',$term,$start,$end);
    
        $data['total_count'] =count($data['result']);

        return json_encode($data);

    }



    




    //fetch executive by customer
    public function FetchData()
    {    
        //fetch sales order
        $cond = array('so_customer'=>$this->request->getPost('ID'));

        $joins1 = array();


        $sales_refference = $this->common_model->FetchWhereUniqueJoin('crm_sales_orders',$cond,$joins1,'so_reffer_no');
        
        $data['sales_reff'] = '<option value="" selected disabled>Select Order Ref</option>';

        foreach($sales_refference as $sales_reff)
        {
            $data['sales_reff'] .='<option value='.$sales_reff->so_id.'>'.$sales_reff->so_reffer_no.'</option>';
            
        }

        //fetch executive
       
        $joins = array(
            array(
                'table' => 'executives_sales_executive',
                'pk'    => 'se_id',
                'fk'    => 'so_sales_executive',
            ),
           

        );


        $quotation_details = $this->common_model->FetchWhereUniqueJoin('crm_sales_orders',$cond,$joins,'so_sales_executive');
       

        $data['quot_det'] = "<option value='' selected disabled>Select Sales Executive</option>"; 

        foreach($quotation_details as $quot_det)
        {
            $data['quot_det'] .='<option value='.$quot_det->se_id.'>'.$quot_det->se_name.'</option>';
            
        }


        //fetch product

        $product_data = $this->common_model->FetchSalesProdByCustomer('crm_sales_orders',$this->request->getPost('ID'));
        
        $data['quot_prod'] = "<option value='' selected> Select Product</option>";
        $uniqueProductIds = []; // Array to store unique product IDs

        foreach ($product_data as $prod_data) {
            // Check if product_details array is not empty
            if (!empty($prod_data->sales_prod_details)) {
                foreach ($prod_data->sales_prod_details as $sales_prod_det) {
                    // Check if the product ID is not already processed
                    if (!in_array($sales_prod_det->product_id, $uniqueProductIds)) {
                        // Add the product ID to the array of unique IDs
                        $uniqueProductIds[] = $sales_prod_det->product_id;
                        // Add the option for this product to the dropdown
                        $option_value = $sales_prod_det->product_id;
                        $option_text = $sales_prod_det->product_details;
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

      
       
        //$data['sales_orders'] = $this->crm_modal->job_profitability($from_date,'so_date',$to_date,'',$data1,'so_customer',$data2,'so_reffer_no',$data3,'so_sales_executive','','','crm_sales_orders',$joins,'so_reffer_no');  
        
        
        $data['sales_orders'] = $this->crm_modal->job_profitability($from_date,'so_date',$to_date,'',$data1,'so_customer',$data2,'so_id',$data3,'so_sales_executive');  

        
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
        
        $data['content'] = view('crm/job_profitability',$data);
 
        return view('crm/report-module-search',$data);
      
    }



    
    public function Pdf($sales_orders, $from_date = '', $to_date = '')
    {
        $title = "JobProfitability";

        $revenue = 0;
        $cash_invoices = 0;
        $credit_invoices = 0;
        $sales_returns = 0;
        $expenses_total = 0;
        $final_gross = 0;
        $final_percentage1 = 0;

        $pdf_data = "";

        if (!empty($sales_orders)) {
            foreach ($sales_orders as $sales_order) {
                $new_date = !empty($sales_order->so_date) ? date('d-M-Y', strtotime($sales_order->so_date)) : '';

                $cash_count = !empty($sales_order->cash_invoice) ? count($sales_order->cash_invoice) : 0;
                $credit_count = !empty($sales_order->credit_invoice) ? count($sales_order->credit_invoice) : 0;
                $sales_return_count = !empty($sales_order->sales_return) ? count($sales_order->sales_return) : 0;
                $total_ref_count = $cash_count + $credit_count + $sales_return_count;

                // Group purchase vouchers by vendor (matching view)
                $vendor_names = [];
                $printedPV = [];
                $groupedPV = [];
                $pvTotals = [];
                $expenses1 = 0;

                if (!empty($sales_order->purchase_vouchers)) {
                    foreach ($sales_order->purchase_vouchers as $pv) {
                        if (!empty($pv->pvp_reffer_id)) {
                            if (!isset($pvTotals[$pv->pvp_reffer_id])) {
                                $pvTotals[$pv->pvp_reffer_id] = 0;
                            }
                            $pvTotals[$pv->pvp_reffer_id] += (float)$pv->pvp_amount;
                            $expenses1 += (float)$pv->pvp_amount;
                        }

                        if (!empty($pv->pv_reffer_id) && !in_array($pv->pv_reffer_id, $printedPV)) {
                            $groupedPV[$pv->cc_customer_name ?? ''][] = $pv;
                            $printedPV[] = $pv->pv_reffer_id;
                        }
                    }

                    foreach ($groupedPV as $vendorPVs) {
                        foreach ($vendorPVs as $pv) {
                            $vendor_names[] = $pv->cc_customer_name ?? '';
                        }
                    }
                }

                // Purchase return vendors & totals
                $printedPR = [];
                $vendor_names_pr = [];
                $pRTotals = [];
                $expenses2 = 0;

                if (!empty($sales_order->purchase_return_prod)) {
                    foreach ($sales_order->purchase_return_prod as $prd) {
                        if (!isset($pRTotals[$prd->prp_purchase_return_id])) {
                            $pRTotals[$prd->prp_purchase_return_id] = 0;
                        }
                        $pRTotals[$prd->prp_purchase_return_id] += (float)$prd->prp_amount;
                        $expenses2 += (float)$prd->prp_amount;

                        if (!empty($prd->pr_reffer_id) && !in_array($prd->pr_reffer_id, $printedPR)) {
                            $vendor_names_pr[] = $prd->cc_customer_name ?? '';
                            $printedPR[] = $prd->pr_reffer_id;
                        }
                    }
                    $vendor_names_pr = array_unique($vendor_names_pr);
                }

                // Check if cash/credit invoice ref exists
                $show_row = true;
                if (!empty($sales_order->cash_invoice)) {
                    foreach ($sales_order->cash_invoice as $cash_val) {
                        if (!empty($cash_val->ci_reffer_no)) {
                            $show_row = false;
                            break;
                        }
                    }
                }
                if ($show_row && !empty($sales_order->credit_invoice)) {
                    foreach ($sales_order->credit_invoice as $credit_val) {
                        if (!empty($credit_val->cci_reffer_no)) {
                            $show_row = false;
                            break;
                        }
                    }
                }

                // Customer & vendor names sub-table
                $cust_html = "<table class='inner-table' width='100%'><tr><td>" . htmlspecialchars((string)($sales_order->cc_customer_name ?? ''), ENT_QUOTES, 'UTF-8') . "</td></tr>";
                if (!empty($vendor_names) || !empty($vendor_names_pr)) {
                    for ($k = 1; $k < $total_ref_count; $k++) {
                        $cust_html .= "<tr><td>&nbsp;</td></tr>";
                    }
                    $printedVendorNames = [];
                    foreach ($vendor_names as $vendor) {
                        if (!in_array($vendor, $printedVendorNames)) {
                            $cust_html .= "<tr><td>" . htmlspecialchars((string)$vendor, ENT_QUOTES, 'UTF-8') . "</td></tr>";
                            $printedVendorNames[] = $vendor;
                        } else {
                            $cust_html .= "<tr><td>&nbsp;</td></tr>";
                        }
                    }
                    foreach ($vendor_names_pr as $vendor) {
                        $cust_html .= "<tr><td>" . htmlspecialchars((string)$vendor, ENT_QUOTES, 'UTF-8') . "</td></tr>";
                    }
                }
                $cust_html .= "</table>";

                // Invoice Ref sub-table
                $inv_ref_html = "<table class='inner-table' width='100%'>";
                if ($show_row) {
                    $inv_ref_html .= "<tr><td align='center'>&nbsp;</td></tr>";
                }
                if (!empty($sales_order->cash_invoice)) {
                    foreach ($sales_order->cash_invoice as $cash_val) {
                        $inv_ref_html .= "<tr><td align='center'>" . htmlspecialchars((string)($cash_val->ci_reffer_no ?? ''), ENT_QUOTES, 'UTF-8') . "</td></tr>";
                    }
                }
                if (!empty($sales_order->credit_invoice)) {
                    foreach ($sales_order->credit_invoice as $credit_val) {
                        $inv_ref_html .= "<tr><td align='center'>" . htmlspecialchars((string)($credit_val->cci_reffer_no ?? ''), ENT_QUOTES, 'UTF-8') . "</td></tr>";
                    }
                }
                if (!empty($sales_order->sales_return)) {
                    foreach ($sales_order->sales_return as $sales_ret) {
                        $inv_ref_html .= "<tr><td align='center'>" . htmlspecialchars((string)($sales_ret->sr_reffer_no ?? ''), ENT_QUOTES, 'UTF-8') . "</td></tr>";
                    }
                }
                foreach ($groupedPV as $vendorPVs) {
                    foreach ($vendorPVs as $pv) {
                        $inv_ref_html .= "<tr><td align='center'>" . htmlspecialchars((string)($pv->pv_vendor_inv ?? ''), ENT_QUOTES, 'UTF-8') . "</td></tr>";
                    }
                }
                $printedPRRefs = [];
                if (!empty($sales_order->purchase_return_prod)) {
                    foreach ($sales_order->purchase_return_prod as $pr) {
                        if (!empty($pr->pr_reffer_id) && !in_array($pr->pr_reffer_id, $printedPRRefs)) {
                            $inv_ref_html .= "<tr><td align='center'>" . htmlspecialchars((string)$pr->pr_reffer_id, ENT_QUOTES, 'UTF-8') . "</td></tr>";
                            $printedPRRefs[] = $pr->pr_reffer_id;
                        }
                    }
                }
                if (!empty($sales_order->petty_cash)) {
                    foreach ($sales_order->petty_cash as $index => $pc) {
                        if ($index == 0) {
                            $inv_ref_html .= "<tr><td align='center'>" . htmlspecialchars((string)($pc->pcv_voucher_no ?? ''), ENT_QUOTES, 'UTF-8') . "</td></tr>";
                        }
                    }
                }
                $printedJV = [];
                if (!empty($sales_order->journal_voucher)) {
                    foreach ($sales_order->journal_voucher as $jv) {
                        if (!empty($jv->jv_voucher_no) && !in_array($jv->jv_voucher_no, $printedJV)) {
                            $inv_ref_html .= "<tr><td align='center'>" . htmlspecialchars((string)$jv->jv_voucher_no, ENT_QUOTES, 'UTF-8') . "</td></tr>";
                            $printedJV[] = $jv->jv_voucher_no;
                        }
                    }
                }
                $inv_ref_html .= "</table>";

                // Revenue calculation & sub-table
                $single_cash = 0;
                $single_credit = 0;
                $single_returns = 0;
                $rev_html = "<table class='inner-table' width='100%'>";

                if (!empty($sales_order->cash_invoice)) {
                    foreach ($sales_order->cash_invoice as $cash_inv) {
                        $cash_invoices += (float)$cash_inv->ci_total_amount;
                        $single_cash += (float)$cash_inv->ci_total_amount;
                        $rev_html .= "<tr><td align='right'>" . format_currency($cash_inv->ci_total_amount) . "</td></tr>";
                    }
                }
                if (!empty($sales_order->credit_invoice)) {
                    foreach ($sales_order->credit_invoice as $credit_inv) {
                        $credit_invoices += (float)$credit_inv->cci_total_amount;
                        $single_credit += (float)$credit_inv->cci_total_amount;
                        $rev_html .= "<tr><td align='right'>" . format_currency($credit_inv->cci_total_amount) . "</td></tr>";
                    }
                }
                if (!empty($sales_order->sales_return)) {
                    foreach ($sales_order->sales_return as $sales_rut) {
                        $sales_returns += (float)$sales_rut->sr_total;
                        $single_returns += (float)$sales_rut->sr_total;
                        $rev_html .= "<tr><td align='right'>-" . format_currency($sales_rut->sr_total) . "</td></tr>";
                    }
                }
                $rev_html .= "</table>";

                $revenue = ($cash_invoices + $credit_invoices) - $sales_returns;
                $row_revenue = ($single_cash + $single_credit) - $single_returns;

                // Expenses calculation & sub-table
                $expenses3 = $expenses4 = $expenses5 = 0;
                $exp_html = "<table class='inner-table' width='100%'>";

                if ($show_row) {
                    $exp_html .= "<tr><td align='right'>&nbsp;</td></tr>";
                }
                if (!empty($sales_order->cash_invoice)) {
                    for ($j = 0; $j < $cash_count; $j++) {
                        $exp_html .= "<tr><td align='right'>&nbsp;</td></tr>";
                    }
                }
                if (!empty($sales_order->credit_invoice)) {
                    for ($j = 0; $j < $credit_count; $j++) {
                        $exp_html .= "<tr><td align='right'>&nbsp;</td></tr>";
                    }
                }
                if (!empty($sales_order->sales_return)) {
                    for ($j = 0; $j < $sales_return_count; $j++) {
                        $exp_html .= "<tr><td align='right'>&nbsp;</td></tr>";
                    }
                }

                if (!empty($groupedPV)) {
                    foreach ($groupedPV as $vendorPVs) {
                        foreach ($vendorPVs as $pv) {
                            $pv_amount = $pvTotals[$pv->pvp_reffer_id] ?? 0;
                            $exp_html .= "<tr><td align='right'>" . format_currency($pv_amount) . "</td></tr>";
                        }
                    }
                } else {
                    foreach ($pvTotals as $pv_amount) {
                        $exp_html .= "<tr><td align='right'>" . format_currency($pv_amount) . "</td></tr>";
                    }
                }

                foreach ($pRTotals as $prp_amount) {
                    $exp_html .= "<tr><td align='right'>-" . format_currency($prp_amount) . "</td></tr>";
                }

                if (!empty($sales_order->petty_cash)) {
                    foreach ($sales_order->petty_cash as $p_cash) {
                        $expenses3 += (float)$p_cash->pci_amount;
                        $exp_html .= "<tr><td align='right'>" . format_currency($p_cash->pci_amount) . "</td></tr>";
                    }
                }

                if (!empty($sales_order->journal_voucher)) {
                    foreach ($sales_order->journal_voucher as $jour_vouch) {
                        if (!empty($jour_vouch->ji_debit)) {
                            $expenses4 += (float)$jour_vouch->ji_debit;
                            $exp_html .= "<tr><td align='right'>" . format_currency($jour_vouch->ji_debit) . "</td></tr>";
                        } elseif (!empty($jour_vouch->ji_credit)) {
                            $expenses5 += (float)$jour_vouch->ji_credit;
                            $exp_html .= "<tr><td align='right'>" . format_currency($jour_vouch->ji_credit) . "</td></tr>";
                        }
                    }
                }
                $exp_html .= "</table>";

                $expenses = ($expenses1 + $expenses3 + $expenses4 + $expenses5) - $expenses2;
                $total_gross_profit = $row_revenue - $expenses;
                $total_percentage = $row_revenue != 0 ? ($total_gross_profit / $row_revenue) * 100 : 0;

                $expenses_total += $expenses;
                $final_gross += $total_gross_profit;

                $so_ref = htmlspecialchars((string)($sales_order->so_reffer_no ?? ''), ENT_QUOTES, 'UTF-8');
                $lpo    = htmlspecialchars((string)($sales_order->so_lpo ?? ''), ENT_QUOTES, 'UTF-8');
                $exec   = htmlspecialchars((string)($sales_order->se_name ?? ''), ENT_QUOTES, 'UTF-8');

                $pdf_data .= "<tr class='outer-row'>
                                <td class='outer-cell' width='65px' align='center' valign='top'>{$new_date}</td>
                                <td class='outer-cell' width='90px' align='center' valign='top'>{$so_ref}</td>
                                <td class='outer-cell p-0' width='180px' valign='top'>{$cust_html}</td>
                                <td class='outer-cell p-0' width='95px' valign='top'>{$inv_ref_html}</td>
                                <td class='outer-cell' width='90px' align='center' valign='top'>{$lpo}</td>
                                <td class='outer-cell' width='90px' align='center' valign='top'>{$exec}</td>
                                <td class='outer-cell p-0' width='80px' valign='top'>{$rev_html}</td>
                                <td class='outer-cell p-0' width='80px' valign='top'>{$exp_html}</td>
                                <td class='outer-cell' width='80px' align='right' valign='top'>" . format_currency($total_gross_profit) . "</td>
                                <td class='outer-cell' width='60px' align='right' valign='top'>" . number_format($total_percentage, 2) . "%</td>
                            </tr>";
            }

            if ($revenue > 0) {
                $final_percentage1 = ($final_gross / $revenue) * 100;
            }
        }

        if ($pdf_data === "") {
            $pdf_data = "<tr><td colspan='10' align='center'>No Data Found !!</td></tr>";
        }

        if (!empty($from_date) && !empty($to_date)) {
            $dates = $from_date . " to " . $to_date;
        } elseif (!empty($from_date)) {
            $dates = "From " . $from_date;
        } elseif (!empty($to_date)) {
            $dates = "To " . $to_date;
        } else {
            $dates = "";
        }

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

        $mpdf->SetTitle('Job Profitability');

        $periodHtml = !empty($dates) ? 'Period : ' . htmlspecialchars($dates, ENT_QUOTES, 'UTF-8') : '';

        $html = '
            <style>
            th, td {
                padding-top: 8px;
                padding-bottom: 8px;
                padding-left: 4px;
                padding-right: 4px;
                font-size: 11px;
            }
            td.p-0 {
                padding: 0;
            }
            .inner-table {
                border-collapse: collapse;
                border-spacing: 0;
            }
            .inner-table td {
                padding-top: 4px;
                padding-bottom: 4px;
                padding-left: 4px;
                padding-right: 4px;
                font-size: 11px;
                border: none;
            }
            td.outer-cell {
                border-bottom: 1px solid #e0e0e0;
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
                    <td align="right"><h3>Job Profitability</h3></td>
                </tr>
            </table>

            <table width="100%" style="margin-top:2px;border-collapse: collapse; border-spacing: 0;border-top:2px solid;">
                <tr>
                    <th align="center" width="65px" style="border-bottom: 2px solid;">Date</th>
                    <th align="center" width="90px" style="border-bottom: 2px solid;">Sales Order Ref</th>
                    <th align="left" width="180px" style="border-bottom: 2px solid;">Customer Name</th>
                    <th align="center" width="95px" style="border-bottom: 2px solid;">Invoice Ref.</th>
                    <th align="center" width="90px" style="border-bottom: 2px solid;">LPO Ref</th>
                    <th align="center" width="90px" style="border-bottom: 2px solid;">Sales Executive</th>
                    <th align="right" width="80px" style="border-bottom: 2px solid;">Revenue</th>
                    <th align="right" width="80px" style="border-bottom: 2px solid;">Expenses</th>
                    <th align="right" width="80px" style="border-bottom: 2px solid;">Gross Profit</th>
                    <th align="right" width="60px" style="border-bottom: 2px solid;">%</th>
                </tr>

                ' . $pdf_data . '

                <tr>
                    <td style="border-top: 2px solid;" width="65px"><b>Total</b></td>
                    <td style="border-top: 2px solid;" colspan="5"></td>
                    <td style="border-top: 2px solid;" width="80px" align="right"><b>' . format_currency($revenue) . '</b></td>
                    <td style="border-top: 2px solid;" width="80px" align="right"><b>' . format_currency($expenses_total) . '</b></td>
                    <td style="border-top: 2px solid;" width="80px" align="right"><b>' . format_currency($final_gross) . '</b></td>
                    <td style="border-top: 2px solid;" width="60px" align="right"><b>' . format_currency($final_percentage1) . '%</b></td>
                </tr>
            </table>
        ';

        $mpdf->WriteHTML($html);

        if (ob_get_length()) {
            ob_clean();
        }

        $this->response->setHeader('Content-Type', 'application/pdf');
        $mpdf->Output($title . '.pdf', \Mpdf\Output\Destination::INLINE);
        exit;
    }
   





}
