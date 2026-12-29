<?php

namespace App\Controllers\Crm;

use App\Controllers\BaseController;


class SalesQuotAnalysisReport extends BaseController
{
    
    



    //view page
    public function index()
    {   
        $data['customer_creation'] = $this->common_model->FetchAllOrder('crm_customer_creation','cc_id','desc');

        $data['products_data'] = $this->common_model->FetchAllOrder('crm_products','product_id','desc');

        $data['sales_executive_data'] = $this->common_model->FetchAllOrder('executives_sales_executive','se_id','desc');
        
        $data['content'] = view('crm/sales-quot-analysis-report',$data);

        return view('crm/report-module',$data);

    }


    public function FetchCustomer()
    {

        $page= !empty($_GET['page']) ? $_GET['page'] : 0;
        $term = !empty($_GET['term']) ? $_GET['term'] : "";
        $resultCount = 10;
        $end = ($page - 1) * $resultCount;       
        $start = $end + $resultCount;
      
        $data['result'] = $this->common_model->FetchAllLimit('crm_customer_creation','cc_customer_name','asc',$term,$start,$end);

        $data['total_count'] = count($data['result']);

        return json_encode($data);

    }

    public function FetchProducts()
    {

        $page= !empty($_GET['page']) ? $_GET['page'] : 0;
        $term = !empty($_GET['term']) ? $_GET['term'] : "";
        $resultCount = 10;
        $end = ($page - 1) * $resultCount;       
        $start = $end + $resultCount;
      
        $data['result'] = $this->common_model->FetchAllLimit('crm_products','product_details','asc',$term,$start,$end);

        $data['total_count'] = count($data['result']);

        return json_encode($data);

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
       
        //Filter 
         
        if(!empty($_GET['form_date']))
        {
            $from_date = $_GET['form_date'];
        }
        else
        {
            $from_date = "";
        }

        if(!empty($_GET['to_date']))
        {
            $to_date = $_GET['to_date'];
        }
        else
        {
            $to_date = "";
        }

        if(!empty($_GET['customer']))
        {
            $data1 = $_GET['customer'];
        }
        else
        {
            $data1 = "";
        }

        if(!empty($_GET['sales_executive']))
        {
            $data2 = $_GET['sales_executive'];
        }
        else
        {
            $data2 = "";
        }

        if(!empty($_GET['product']))
        {
            $data3 = $_GET['product'];
        }
        else
        {
            $data3 = "";
        }
        

      

        //$data['quotation_data'] = $this->crm_modal->sales_quot_analysis($from_date,'qd_date',$to_date,'',$data1,'qd_customer',$data2,'qd_sales_executive',$data3,'qpd_product_description','','','crm_quotation_details',$joins,'qd_reffer_no',$joins1,'qpd_quotation_details','crm_quotation_product_details');  
        

        $data['quotation_data'] = $this->crm_modal->sales_quot_analysis($from_date,'qd_date',$to_date,'',$data1,'qd_customer',$data2,'qd_sales_executive',$data3,'qpd_product_description');  
        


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
            $this->Pdf($data['quotation_data'],$data['from_dates'],$data['to_dates']);
        }

        $data['customer_creation'] = $this->common_model->FetchAllOrder('crm_customer_creation','cc_id','desc');

        $data['products_data'] = $this->common_model->FetchAllOrder('crm_products','product_id','desc');

        $data['sales_executive'] = $this->common_model->FetchAllOrder('executives_sales_executive','se_id','desc');
        
        $data['sales_executive_data'] = $this->common_model->FetchAllOrder('executives_sales_executive','se_id','desc');
       
        $data['content'] = view('crm/sales-quot-analysis-report',$data);

      

        return view('crm/report-module-search',$data);
        
    }

    

    public function Pdf($quotation_data, $from_date = '', $to_date = '')
    {
        $pdf_data = "";
        $quot_prod_total = 0;
        $sales_prod_total = 0;
        $diff_total = 0;
        $quot_diff_total = 0;
        $sl_no = 1;

        if (!empty($quotation_data)) {
            foreach ($quotation_data as $quot_data) {
                $new_date = !empty($quot_data->qd_date) ? date('d-M-Y', strtotime($quot_data->qd_date)) : '';
                $qd_ref   = htmlspecialchars((string)($quot_data->qd_reffer_no ?? ''), ENT_QUOTES, 'UTF-8');
                $cust     = htmlspecialchars((string)($quot_data->cc_customer_name ?? ''), ENT_QUOTES, 'UTF-8');
                $exec     = htmlspecialchars((string)($quot_data->se_name ?? ''), ENT_QUOTES, 'UTF-8');

                $quot_products = $quot_data->quotation_product ?? [];
                $is_first_quot_row = true;

                if (!empty($quot_products)) {
                    foreach ($quot_products as $quot_prod) {
                        $prod_name = htmlspecialchars((string)($quot_prod->product_details ?? ''), ENT_QUOTES, 'UTF-8');
                        $qty_disp  = htmlspecialchars((string)($quot_prod->qpd_quantity ?? ''), ENT_QUOTES, 'UTF-8');
                        $qpd_rate  = (float)($quot_prod->qpd_rate ?? 0);
                        $qpd_disc  = (float)($quot_prod->qpd_discount ?? 0);
                        $qpd_amt   = (float)($quot_prod->qpd_amount ?? 0);

                        $quot_prod_total += $qpd_amt;

                        $sales_orders = $quot_prod->sales_orders ?? [];
                        if (!empty($sales_orders)) {
                            $is_first_prod_row = true;
                            foreach ($sales_orders as $sal_ord) {
                                $so_ref    = htmlspecialchars((string)($sal_ord->so_reffer_no ?? ''), ENT_QUOTES, 'UTF-8');
                                $spd_amt   = (float)($sal_ord->spd_amount ?? 0);
                                $diff      = $qpd_amt - $spd_amt;

                                $sales_prod_total += $spd_amt;
                                $diff_total += $diff;

                                $pdf_data .= '<tr>';
                                $pdf_data .= '<td align="center">' . ($is_first_quot_row ? $sl_no : '') . '</td>';
                                $pdf_data .= '<td align="center" style="white-space: nowrap;">' . ($is_first_quot_row ? $new_date : '') . '</td>';
                                $pdf_data .= '<td align="center" style="white-space: nowrap;">' . ($is_first_quot_row ? $qd_ref : '') . '</td>';
                                $pdf_data .= '<td align="left">' . ($is_first_quot_row ? $cust : '') . '</td>';
                                $pdf_data .= '<td align="center">' . ($is_first_quot_row ? $exec : '') . '</td>';
                                $pdf_data .= '<td align="left">' . ($is_first_prod_row ? $prod_name : '') . '</td>';
                                $pdf_data .= '<td align="center">' . ($is_first_prod_row ? $qty_disp : '') . '</td>';
                                $pdf_data .= '<td align="right">' . ($is_first_prod_row ? format_currency($qpd_rate) : '') . '</td>';
                                $pdf_data .= '<td align="right">' . ($is_first_prod_row ? format_currency($qpd_disc) . '%' : '') . '</td>';
                                $pdf_data .= '<td align="right">' . ($is_first_prod_row ? format_currency($qpd_amt) : '') . '</td>';
                                $pdf_data .= '<td align="center" style="white-space: nowrap;">' . $so_ref . '</td>';
                                $pdf_data .= '<td align="right">' . format_currency($spd_amt) . '</td>';
                                $pdf_data .= '<td align="right">' . format_currency($diff) . '</td>';
                                $pdf_data .= '</tr>';

                                $is_first_quot_row = false;
                                $is_first_prod_row = false;
                            }
                        } else {
                            $quot_diff_total += $qpd_amt;

                            $pdf_data .= '<tr>';
                            $pdf_data .= '<td align="center">' . ($is_first_quot_row ? $sl_no : '') . '</td>';
                            $pdf_data .= '<td align="center" style="white-space: nowrap;">' . ($is_first_quot_row ? $new_date : '') . '</td>';
                            $pdf_data .= '<td align="center" style="white-space: nowrap;">' . ($is_first_quot_row ? $qd_ref : '') . '</td>';
                            $pdf_data .= '<td align="left">' . ($is_first_quot_row ? $cust : '') . '</td>';
                            $pdf_data .= '<td align="center">' . ($is_first_quot_row ? $exec : '') . '</td>';
                            $pdf_data .= '<td align="left">' . $prod_name . '</td>';
                            $pdf_data .= '<td align="center">' . $qty_disp . '</td>';
                            $pdf_data .= '<td align="right">' . format_currency($qpd_rate) . '</td>';
                            $pdf_data .= '<td align="right">' . format_currency($qpd_disc) . '%</td>';
                            $pdf_data .= '<td align="right">' . format_currency($qpd_amt) . '</td>';
                            $pdf_data .= '<td align="center"></td>';
                            $pdf_data .= '<td align="right"></td>';
                            $pdf_data .= '<td align="right">' . format_currency($qpd_amt) . '</td>';
                            $pdf_data .= '</tr>';

                            $is_first_quot_row = false;
                        }
                    }
                } else {
                    $pdf_data .= '<tr>';
                    $pdf_data .= '<td align="center">' . $sl_no . '</td>';
                    $pdf_data .= '<td align="center" style="white-space: nowrap;">' . $new_date . '</td>';
                    $pdf_data .= '<td align="center" style="white-space: nowrap;">' . $qd_ref . '</td>';
                    $pdf_data .= '<td align="left">' . $cust . '</td>';
                    $pdf_data .= '<td align="center">' . $exec . '</td>';
                    $pdf_data .= '<td colspan="8"></td>';
                    $pdf_data .= '</tr>';
                }

                $sl_no++;
            }
        }

        $final_diff_total = $diff_total + $quot_diff_total;

        if ($pdf_data === "") {
            $pdf_data = '<tr><td colspan="13" align="center">No Data Found !!</td></tr>';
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

        $title = "Sales_Quotation_Analysis_Report";

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'Letter-L',
            'default_font_size' => 8,
            'margin_left' => 5,
            'margin_right' => 5,
            'autoPageBreak' => true,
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

        $mpdf->SetTitle('Sales Quotation Analysis Report');

        $periodHtml = !empty($dates) ? 'Period : ' . htmlspecialchars($dates, ENT_QUOTES, 'UTF-8') : '';

        $html = '
        <style>
            th, td {
                padding-top: 8px;
                padding-bottom: 8px;
                padding-left: 4px;
                padding-right: 4px;
                font-size: 10px;
                vertical-align: top;
            }
            p {
                font-size: 12px;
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
                <td align="right"><h3>Sales Quotation Analysis Report</h3></td>
            </tr>
        </table>

        <table width="100%" style="margin-top:2px;border-collapse: collapse; border-spacing: 0;border-top:2px solid;">
            <tr>
                <th align="center" width="35px" style="border-bottom: 2px solid; white-space: nowrap;">Sl no</th>
                <th align="center" width="65px" style="border-bottom: 2px solid; white-space: nowrap;">Date</th>
                <th align="center" width="85px" style="border-bottom: 2px solid; white-space: nowrap;">Quotation Ref</th>
                <th align="left" width="115px" style="border-bottom: 2px solid;">Customer Name</th>
                <th align="center" width="80px" style="border-bottom: 2px solid;">Sales Executive</th>
                <th align="left" width="185px" style="border-bottom: 2px solid;">Product</th>
                <th align="center" width="50px" style="border-bottom: 2px solid;">Quantity</th>
                <th align="right" width="60px" style="border-bottom: 2px solid;">Rate</th>
                <th align="right" width="55px" style="border-bottom: 2px solid;">Discount</th>
                <th align="right" width="70px" style="border-bottom: 2px solid;">Amount</th>
                <th align="center" width="80px" style="border-bottom: 2px solid; white-space: nowrap;">Sales Order</th>
                <th align="right" width="70px" style="border-bottom: 2px solid;">Amount</th>
                <th align="right" width="70px" style="border-bottom: 2px solid;">Difference</th>
            </tr>

            ' . $pdf_data . '

            <tr>
                <td style="border-top: 2px solid; font-weight:bold;">Total</td>
                <td style="border-top: 2px solid;" colspan="8"></td>
                <td style="border-top: 2px solid; text-align:right; font-weight:bold;">' . format_currency($quot_prod_total) . '</td>
                <td style="border-top: 2px solid;"></td>
                <td style="border-top: 2px solid; text-align:right; font-weight:bold;">' . format_currency($sales_prod_total) . '</td>
                <td style="border-top: 2px solid; text-align:right; font-weight:bold;">' . format_currency($final_diff_total) . '</td>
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