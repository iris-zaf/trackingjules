<?php
	
require_once(DIR_SYSTEM . 'dompdf/autoload.inc.php');
use Dompdf\Dompdf;

class ControllerTrackingReports extends Controller {
	private $error = array();

	public function index() {
		if (!$this->customer->isLogged()) {
			$this->response->redirect($this->url->link('account/login','',true));
		}
		$this->load->language('tracking/trackingsa');

		$this->document->setTitle($this->language->get('heading_title'));
		
		$this->load->model('tracking/trackingsa');
		
		$this->getList();
	}
	
	public function delete() 
	{
		$this->document->setTitle($this->language->get('heading_title'));
		$this->load->language('tracking/trackingsa');
		$this->load->model('tracking/trackingsa');

		if (isset($this->request->get['track_id'])) {
			$track_id = $this->request->get['track_id'];
		} else {
			$track_id = 0;
		}
		

		$result = $this->model_tracking_trackingsa->removeDetailTrack($track_id);
		if ($result)
		{
			$this->session->data['success'] = $this->language->get('text_success');
		}else{
			$this->session->data['error_warning'] = $this->language->get('error_warning_delete');
		}

		$this->getList();
	}
	
	protected function getList() {
		
		$data['column_track_id_group'] 			= $this->language->get('column_track_id_group');
		$data['column_track_group_status_id'] 	= $this->language->get('column_track_group_status_id');
		$data['column_customer_id_to'] 		= $this->language->get('column_customer_id_to');
		$data['column_metaforeas_id'] 		= $this->language->get('column_metaforeas_id');
		$data['column_voucher_courier'] 	= $this->language->get('column_voucher_courier');
		$data['column_sxolia'] 				= $this->language->get('column_sxolia');
		$data['column_digital_signature'] 	= $this->language->get('column_digital_signature');
		$data['column_ip_address'] 			= $this->language->get('column_ip_address');
		$data['column_state'] 				= $this->language->get('column_state');
		$data['column_date_added'] 			= $this->language->get('column_date_added');
		$data['column_date_modified'] 		= $this->language->get('column_date_modified');
		$data['column_action'] 				= $this->language->get('column_action');
		
		$data['entry_track_id'] 		= $this->language->get('entry_track_id');
		$data['entry_track_id_group'] 		= $this->language->get('entry_track_id_group');
		$data['entry_customer_id_to'] 		= $this->language->get('entry_customer_id_to');
		$data['entry_customer_id_to'] 		= $this->language->get('entry_customer_id_to');
		$data['entry_metaforeas_id'] 		= $this->language->get('entry_metaforeas_id');
		$data['entry_topshop_doctrn_id'] 	= $this->language->get('entry_topshop_doctrn_id');
		$data['entry_voucher_courier'] 	= $this->language->get('entry_voucher_courier');
		$data['entry_date_added'] 			= $this->language->get('entry_date_added');
		$data['entry_date_modified'] 		= $this->language->get('entry_date_modified');
		
		$data['text_master_statuses'] 	=	$this->language->get('text_master_statuses');
		$data['text_state'] 			=	$this->language->get('text_state');
		$data['heading_title'] 			=	$this->language->get('heading_title');
		$this->document->setTitle($data['heading_title']);
		

		if (isset($this->request->get['filter_track_id'])) {
			$filter_track_id = $this->request->get['filter_track_id'];
		} else {
			$filter_track_id = '';
		}
		
		if (isset($this->request->get['filter_track_group_id'])) {
			$filter_track_group_id = $this->request->get['filter_track_group_id'];
		} else {
			$filter_track_group_id = '';
		}
		
		
		if (isset($this->request->get['filter_customer_id_to'])) {
			$filter_customer_id_to = $this->request->get['filter_customer_id_to'];
		} else {
			$filter_customer_id_to = '';
		}
		
		if (isset($this->request->get['filter_customer_id_from'])) {
			$filter_customer_id_from = $this->request->get['filter_customer_id_from'];
		} else {
			$filter_customer_id_from = '';
		}
		
		if (isset($this->request->get['filter_metaforeas_id'])) {
			$filter_metaforeas_id = $this->request->get['filter_metaforeas_id'];
		} else {
			$filter_metaforeas_id = '';
		}
		
		if (isset($this->request->get['filter_track_status_id_final'])) {
			$filter_track_status_id_final = $this->request->get['filter_track_status_id_final'];
		} else {
			$filter_track_status_id_final = '';
		}

		if (isset($this->request->get['filter_track_status_id']) && $this->request->get['filter_track_status_id'] != '') {
			$filter_track_status_id = explode(",",$this->request->get['filter_track_status_id']);
			if (count($filter_track_status_id) == 0)
			{
				$filter_track_status_id = $this->request->get['filter_track_status_id'];
			}
		} else {
			$filter_track_status_id = '';
		}
		
		if (isset($this->request->get['filter_track_group_status_id']) && $this->request->get['filter_track_group_status_id'] != '') {
			$filter_track_group_status_id = explode(",",$this->request->get['filter_track_group_status_id']);
			if (count($filter_track_group_status_id) == 0)
			{
				$filter_track_group_status_id = $this->request->get['filter_track_group_status_id'];
			}
		} else {
			$filter_track_group_status_id = '';
		}
		
		

		if (isset($this->request->get['filter_date_added_from'])) {
			$filter_date_added_from = $this->request->get['filter_date_added_from'];
		} else {
			$filter_date_added_from = '';
		}
		if (isset($this->request->get['filter_date_added_to'])) {
			$filter_date_added_to = $this->request->get['filter_date_added_to'];
		} else {
			$filter_date_added_to = '';
		}
		if (isset($this->request->get['filter_date_modified'])) {
			$filter_date_modified = $this->request->get['filter_date_modified'];
		} else {
			$filter_date_modified = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'track_id';
		}
		
		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'track_id_group';
		}

		if (isset($this->request->get['order'])) {
			$order = $this->request->get['order'];
		} else {
			$order = 'DESC';
		}

		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}
		if (isset($this->request->get['page_hub'])) {
			$page_hub = (int)$this->request->get['page_hub'];
		} else {
			$page_hub = 1;
		}
		#build url for pagination and breadcrumbs
		$url = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}
		
		if (isset($this->request->get['filter_track_group_id'])) {
			$url .= '&filter_track_group_id=' . $this->request->get['filter_track_group_id'];
		}

		if (isset($this->request->get['filter_customer_id_from'])) {
			$url .= '&filter_customer_id_from=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_from'], ENT_QUOTES, 'UTF-8'));
		}
		
		if (isset($this->request->get['filter_customer_id_to'])) {
			$url .= '&filter_customer_id_to=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_to'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_metaforeas_id'])) {
			$url .= '&filter_metaforeas_id=' . $this->request->get['filter_metaforeas_id'];
		}

		if (isset($this->request->get['filter_track_status_id'])) {
			$url .= '&filter_track_status_id=' . $this->request->get['filter_track_status_id'];
		}
		
		if (isset($this->request->get['filter_track_status_id_final'])) {
			$url .= '&filter_track_status_id_final=' . $this->request->get['filter_track_status_id_final'];
		}
		
		if (isset($this->request->get['filter_track_group_status_id'])) {
			$url .= '&filter_track_group_status_id=' . $this->request->get['filter_track_group_status_id'];
		}

		if (isset($this->request->get['filter_date_added_from'])) {
			$url .= '&filter_date_added_from=' . $this->request->get['filter_date_added_from'];
		}
		if (isset($this->request->get['filter_date_added_to'])) {
			$url .= '&filter_date_added_to=' . $this->request->get['filter_date_added_to'];
		}
		if (isset($this->request->get['filter_date_modified'])) {
			$url .= '&filter_date_modified=' . $this->request->get['filter_date_modified'];
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}
		
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('tracking/home', '', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('tracking/trackingsa',  $url, true)
		);

		//$data['add'] = $this->url->link('tracking/trackings_form',  $url, true);
		$data['delete'] = str_replace('&amp;', '&', $this->url->link('tracking/trackingsa/delete',  $url, true));
		
		$data['trackings'] = array();

		$filter_data = array(
			'filter_track_id'        		=> $filter_track_id,
			'filter_track_group_id'     	=> $filter_track_group_id,
			'filter_customer_id_from'		=> $filter_customer_id_from,
			'filter_customer_id_to'	    	=> $filter_customer_id_to,
			'filter_metaforeas_id'	    	=> $filter_metaforeas_id,
			'filter_track_status_id' 		=> $filter_track_status_id,
			'filter_track_status_id_final' 	=> $filter_track_status_id_final,
			'filter_track_group_status_id' 	=> $filter_track_group_status_id,
			'filter_date_added_from'    	=> $filter_date_added_from,
			'filter_date_added_to'     		=> $filter_date_added_to,
			'filter_date_modified'   		=> $filter_date_modified,
			'sort'                   		=> $sort,
			'order'                  		=> $order,
			'start'                  		=> ($page - 1) * $this->config->get('config_limit_admin'),
			'limit'                  		=> $this->config->get('config_limit_admin')
		);

		
		//var_dump($data['chart_filters']);exit;
		$tracking_total = $this->model_tracking_trackingsa->getTotalTrackingDetails($filter_data);
		$results = $this->model_tracking_trackingsa->getTrackingDetails($filter_data);
		//var_dump($results);exit;
		$filter_data_chart = $filter_data;
		unset($filter_data_chart['start'], $filter_data_chart['limit']);

		$results_chart = $this->model_tracking_trackingsa->getTrackingDetails($filter_data_chart);
		$status_totals_master = array();  
		 
		//var_dump($filter_data);exit;
		foreach ($results_chart  as $row) {
			$label = $row['track_group_status_name']; 

			if (!isset($status_totals_master[$label])) {
				$status_totals_master[$label] = 0;
			}

			$status_totals_master[$label]++;
		}

		$data['chart_data_master'] = array();

		foreach ($status_totals_master as $label => $count) {
			$data['chart_data_master'][] = array(
				'label' => $label,
				'value' => (int)$count
			);
		}
		
		$status_totals_detail = array(); 
		
		foreach ($results_chart  as $row) {
			$label = $row['track_status_name']; 

			if (!isset($status_totals_detail[$label])) {
				$status_totals_detail[$label] = 0;
			}

			$status_totals_detail[$label]++;
		}

		$data['chart_data_detail'] = array();

		foreach ($status_totals_detail as $label => $count) {
			$data['chart_data_detail'][] = array(
				'label' => $label,
				'value' => (int)$count
			);
		}
		
		foreach ($results as $result) 
		{
			if ($this->customer->isLogged() && $result['track_status_id'] < 20) {
				$delete_url = $this->url->link('tracking/trackingsa/delete',  'track_id=' . $result['track_id'] . $url, true);
			} else {
				$delete_url = '';
			}
			if ($this->customer->isLogged() && $result['track_status_id'] < 20) {
				$edit_url = $this->url->link('tracking/apostoles',  'track_id_group=' . $result['track_id_group'] . $url, true);
			} else {
				$edit_url = '';
			}

			$data['trackings'][] = array(
				'track_id'      		=> $result['track_id'],
				'track_id_group'   		=> $result['track_id_group'],
				'track_status_id' 		=> $result['track_status_id'],
				'track_group_status_id'	=> $result['track_group_status_id'],
				'track_group_status_name' => $result['track_group_status_name'],
				'track_status_name' 	=> $result['track_status_name'],
				'customer_from'    		=> $result['customer_from'],
				'customer_id_from'  	=> $result['customer_id_from'],
				'customer_to'    		=> $result['customer_to'],
				'customer_id_to'    	=> $result['customer_id_to'],
				'metaforeas_id'    		=> $result['metaforeas_id'],
				'metaforeas_name'   	=> $result['metaforeas_name'],
				'barcode_scan'		 	=> $result['barcode_scan'],
				'topshop_doctrn_id' 	=> $result['topshop_doctrn_id'],
				'aberon_wms_id' 		=> $result['aberon_wms_id'],
				'voucher_courier'  		=> $result['voucher_courier'],
				'voucher_zakcret'  		=> $result['voucher_zakcret'],
				'date_added'    		=> date($this->language->get('datetime_format'), strtotime($result['date_added'])),
				'analytiko_istoriko_link'	=> $this->url->link('tracking/trackingsa/analytiko_istoriko',  '&track_id_group=' . $result['track_id_group'] . $url, true),
				'track_id_group_deltio_link'=> $this->url->link('tracking/trackingsa/deltio',  '&track_id_group=' . $result['track_id_group'] . $url, true),

				'delete_url'        	=> $delete_url,
				'edit_url'        		=> $edit_url,
				'view'          		=> $this->url->link('tracking/trackingsa/info',  '&track_id=' . $result['track_id'] . $url, true),
				
			);
		}
		
		//for chart hub
		
		$hub_chart_raw = $this->model_tracking_trackingsa->getTrackingFromHubChartData($filter_data_chart);
		$data['chart_data_hub'] = array();
		foreach ($hub_chart_raw as $row) {
			$data['chart_data_hub'][] = array(
				'label' => $row['track_status_name'],
				'value' => $row['total'],
				'track_status_id' => $row['track_status_id'],
			);
		}
		$data['total_hub'] = array_sum(array_column($data['chart_data_hub'], 'value'));
		
		//for chart gl
		$gl_chart_raw = $this->model_tracking_trackingsa->getTrackingFromGLPostChartData($filter_data_chart);
		$data['chart_data_gl'] = array();
		foreach ($gl_chart_raw as $row) {
			$data['chart_data_gl'][] = array(
				'label' => $row['track_status_name'],
				'value' => $row['total'],
				'track_status_id' => $row['track_status_id'],
			);
		}
	
		$data['total_gl'] = array_sum(array_column($data['chart_data_gl'], 'value'));

		//for chart hub history
		$hub_history_chart_raw = $this->model_tracking_trackingsa->getTrackingHubHistoryChartData($filter_data_chart);
		$data['chart_data_hub_history'] = array();
		foreach ($hub_history_chart_raw as $row) {
			$label = $row['track_status_name'];
			if ($row['mega_type'] != 'NONE') {
				$label .= ' (' . $row['mega_type'] . ')';
			}
			$data['chart_data_hub_history'][] = array(
				'label' => $label,
				'value' => $row['total'],
				'track_status_id' => $row['track_status_id'],
				'mega_type' => $row['mega_type']
			);
		}
		$data['total_hub_history'] = array_sum(array_column($data['chart_data_hub_history'], 'value'));
	
		$data['totalpending'] = $this->model_tracking_trackingsa->getTotalPendingDetail();
		$data['totalpendingcc'] = $this->model_tracking_trackingsa->getTotalPendingDetailCC();
		$data['totalpendinggt'] = $this->model_tracking_trackingsa->getTotalPendingDetailGC();
		$data['totalpendinggl'] = $this->model_tracking_trackingsa->getTotalPendingDetailGL();
		$data['totalpendingzc'] = $this->model_tracking_trackingsa->getTotalPendingDetailZC();
		$data['totalcompleted'] = $this->model_tracking_trackingsa->getTotalCompletedDetail();
		$data['all'] = $this->model_tracking_trackingsa->getTotalTrackingDetails();
		$data['export'] = $this->url->link('tracking/reports/exportExcelDetails', $url, true);
		$data['exporthub'] = $this->url->link('tracking/reports/exportExcelHub', $url, true);
		$data['exportgl'] = $this->url->link('tracking/reports/exportExcelGL', $url, true);
		$data['exporthubhistory'] = $this->url->link('tracking/reports/exportExcelHubHistory', $url, true);
		if (isset($this->session->data['error_warning'])) {
			$data['error_warning'] = $this->session->data['error_warning'];

			unset($this->session->data['error_warning']);
		} else {
			$data['error_warning'] = '';
		}
		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}
		
		if (isset($this->request->post['selected'])) {
			$data['selected'] = (array)$this->request->post['selected'];
		} else {
			$data['selected'] = array();
		}

		#sorting link
		
		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&order=ASC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}
		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}
		
		$data['sort_track_id'] 			= $this->url->link('tracking/trackingsa',  '&sort=td.track_id' . $url, true);
		$data['sort_track_id_group'] 	= $this->url->link('tracking/trackingsa',  '&sort=td.track_id_group' . $url, true);
		$data['sort_track_status_id'] 	= $this->url->link('tracking/trackingsa',  '&sort=td.track_status_id' . $url, true);
		$data['sort_customer_id_from'] 	= $this->url->link('tracking/trackingsa',  '&sort=tm.customer_id_from' . $url, true);
		$data['sort_customer_id_to'] 	= $this->url->link('tracking/trackingsa',  '&sort=td.customer_id_to' . $url, true);
		$data['sort_voucher_courier'] 	= $this->url->link('tracking/trackingsa',  '&sort=td.voucher_courier' . $url, true);
		$data['sort_topshop_doctrn_id'] = $this->url->link('tracking/trackingsa',  '&sort=td.topshop_doctrn_id' . $url, true);
		$data['sort_metaforeas_name'] 	= $this->url->link('tracking/trackingsa',  '&sort=tmet.name' . $url, true);
		$data['sort_date_added'] 		= $this->url->link('tracking/trackingsa',  '&sort=td.date_added' . $url, true);


		#build url for pagination 
		$url = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}
		
		if (isset($this->request->get['filter_track_group_id'])) {
			$url .= '&filter_track_group_id=' . $this->request->get['filter_track_group_id'];
		}

		if (isset($this->request->get['filter_customer_id_from'])) {
			$url .= '&filter_customer_id_from=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_from'], ENT_QUOTES, 'UTF-8'));
		}
		
		if (isset($this->request->get['filter_customer_id_to'])) {
			$url .= '&filter_customer_id_to=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_to'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_metaforeas_id'])) {
			$url .= '&filter_metaforeas_id=' . $this->request->get['filter_metaforeas_id'];
		}

		if (isset($this->request->get['filter_track_status_id'])) {
			$url .= '&filter_track_status_id=' . $this->request->get['filter_track_status_id'];
		}
		
		if (isset($this->request->get['filter_track_status_id_final'])) {
			$url .= '&filter_track_status_id_final=' . $this->request->get['filter_track_status_id_final'];
		}
		
		if (isset($this->request->get['filter_track_group_status_id'])) {
			$url .= '&filter_track_group_status_id=' . $this->request->get['filter_track_group_status_id'];
		}

		if (isset($this->request->get['filter_date_added_from'])) {
			$url .= '&filter_date_added_from=' . $this->request->get['filter_date_added_from'];
		}
		if (isset($this->request->get['filter_date_added_to'])) {
			$url .= '&filter_date_added_to=' . $this->request->get['filter_date_added_to'];
		}
		if (isset($this->request->get['filter_date_modified'])) {
			$url .= '&filter_date_modified=' . $this->request->get['filter_date_modified'];
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$pagination = new Pagination();
		$pagination->total = $tracking_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('tracking/trackingsa',  $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($tracking_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($tracking_total - $this->config->get('config_limit_admin'))) ? $tracking_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $tracking_total, ceil($tracking_total / $this->config->get('config_limit_admin')));

		$url_hub = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url_hub .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}

		if (isset($this->request->get['filter_track_group_id'])) {
			$url_hub .= '&filter_track_group_id=' . $this->request->get['filter_track_group_id'];
		}

		if (isset($this->request->get['filter_customer_id_from'])) {
			$url_hub .= '&filter_customer_id_from=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_from'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_customer_id_to'])) {
			$url_hub .= '&filter_customer_id_to=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_to'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_metaforeas_id'])) {
			$url_hub .= '&filter_metaforeas_id=' . $this->request->get['filter_metaforeas_id'];
		}

		if (isset($this->request->get['filter_track_status_id'])) {
			$url_hub .= '&filter_track_status_id=' . $this->request->get['filter_track_status_id'];
		}

		if (isset($this->request->get['filter_track_status_id_final'])) {
			$url_hub .= '&filter_track_status_id_final=' . $this->request->get['filter_track_status_id_final'];
		}

		if (isset($this->request->get['filter_track_group_status_id'])) {
			$url_hub .= '&filter_track_group_status_id=' . $this->request->get['filter_track_group_status_id'];
		}

		if (isset($this->request->get['filter_date_added_from'])) {
			$url_hub .= '&filter_date_added_from=' . $this->request->get['filter_date_added_from'];
		}

		if (isset($this->request->get['filter_date_added_to'])) {
			$url_hub .= '&filter_date_added_to=' . $this->request->get['filter_date_added_to'];
		}

		if (isset($this->request->get['filter_date_modified'])) {
			$url_hub .= '&filter_date_modified=' . $this->request->get['filter_date_modified'];
		}

		if (isset($this->request->get['sort'])) {
			$url_hub .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url_hub .= '&order=' . $this->request->get['order'];
		}

		if (isset($this->request->get['page'])) {
			$url_hub .= '&page=' . $this->request->get['page'];
		}
		//var_dump($data['results']);exit;
		$data['filter_track_group_id'] 		= $filter_track_group_id;
		$data['filter_track_id'] 			= $filter_track_id;
		$data['filter_metaforeas_id'] 		= $filter_metaforeas_id;
		$data['filter_customer_id_from'] 	= $filter_customer_id_from;
		$data['filter_customer_id_to'] 		= $filter_customer_id_to;
		$data['filter_track_status_id'] 	= $filter_track_status_id;
		$data['filter_track_status_id_final'] 	= $filter_track_status_id_final;
		$data['filter_track_group_status_id']= $filter_track_group_status_id;
		$data['filter_date_added_from'] 	= $filter_date_added_from;
		$data['filter_date_added_to'] 		= $filter_date_added_to;
		$data['filter_date_modified'] 		= $filter_date_modified;

		$data['sort'] = $sort;
		$data['order'] = $order;
		
		#using for filter selected boxes
		$data['track_detail_statuses'] = $this->tracking->getTrackDetailsStatuses();
		//var_dump($data['track_detail_statuses']);exit;
		$data['track_master_statuses'] = $this->tracking->getTrackMasterStatuses();
		$data['metaforeis'] = $this->tracking->getMetaforeis();
		$data['customers'] = $this->tracking->getCustomers();
		$data['header'] 	= $this->load->controller('common/header');
		//$data['column_left']= $this->load->controller('common/column_left');
		$data['footer'] 	= $this->load->controller('common/footer');
		
		$this->response->setOutput($this->load->view('tracking/reports_list', $data));
	}
	
	
	
	public function info() {
		$this->load->model('tracking/trackingsa');
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);


		if (isset($this->request->get['track_id'])) {
			$track_id = $this->request->get['track_id'];
		} else {
			$track_id = 0;
		}

		$tracking_detail_info = $this->model_tracking_trackingsa->getTrackingDetail($track_id);

		if ($tracking_detail_info) {
			$this->load->language('tracking/trackingsa');

			$this->document->setTitle($this->language->get('heading_title'));

			
			$data['text_order'] = sprintf($this->language->get('text_order'), $this->request->get['track_id']);

			$url = '';

			if (isset($this->request->get['filter_track_id'])) {
				$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
			}
			
			if (isset($this->request->get['filter_customer_to'])) {
				$url .= '&filter_customer_to=' . urlencode(html_entity_decode($this->request->get['filter_customer_to'], ENT_QUOTES, 'UTF-8'));
			}
		
			if (isset($this->request->get['filter_track_status_id'])) {
				$url .= '&filter_track_status_id=' . $this->request->get['filter_track_status_id'];
			}
			
			if (isset($this->request->get['filter_track_status_id_final'])) {
				$url .= '&filter_track_status_id_final=' . $this->request->get['filter_track_status_id_final'];
			}

			if (isset($this->request->get['filter_date_added'])) {
				$url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
			}


			if (isset($this->request->get['sort'])) {
				$url .= '&sort=' . $this->request->get['sort'];
			}

			if (isset($this->request->get['order'])) {
				$url .= '&order=' . $this->request->get['order'];
			}

			if (isset($this->request->get['page'])) {
				$url .= '&page=' . $this->request->get['page'];
			}

			$data['breadcrumbs'] = array();

			$data['breadcrumbs'][] = array(
				'text' => $this->language->get('text_home'),
				'href' => $this->url->link('tracking/view', '', true)
			);

			$data['breadcrumbs'][] = array(
				'text' => $this->language->get('heading_title'),
				'href' => $this->url->link('tracking/trackingsa',  $url, true)
			);

		
			$data['cancel'] = $this->url->link('tracking/trackingsa',  $url, true);
			$data['track_id'] = (int)$this->request->get['track_id'];
			$data['track_id_group'] = $tracking_detail_info['track_id_group'];
			$data['track_status_id'] = $tracking_detail_info['track_status_id'];
			$data['track_status_name'] = $tracking_detail_info['track_status_name'];
			$data['customer_id_to'] = $tracking_detail_info['customer_id_to'];
			$data['customer_to'] = $tracking_detail_info['customer_to'];
			$data['barcode_scan'] = $tracking_detail_info['barcode_scan'];
			$data['voucher_courier'] = $tracking_detail_info['voucher_courier'];
			$data['date_added'] = date($this->language->get('datetime_format'), strtotime($tracking_detail_info['date_added']));
			$data['detail_trans'] = array();
			$detail_trans = $this->model_tracking_trackingsa->getTrackingDetailTrans($this->request->get['track_id']);

			foreach ($detail_trans as $trans) {

				$data['detail_trans'][] = array(
					'detail_trans_id' 	=> $trans['detail_trans_id'],
					'track_id' 			=> $trans['track_id'],
					'track_id_group' 	=> $trans['track_id_group'],
					'track_status_name' => $trans['track_status_name'],
					'customer_id_added' 		=> $trans['customer_id_added'],
					'customer_added' 		=> $trans['customer_added'],
					'ip_address' 		=> $trans['ip_address'],
					'date_added' 		=> date($this->language->get('datetime_format'), strtotime($trans['date_added'])),
					
				);
			}
			//var_dump($data);
			$data['header'] = $this->load->controller('common/header');
			$data['column_left'] = $this->load->controller('common/column_left');
			$data['footer'] = $this->load->controller('common/footer');
			$this->response->setOutput($this->load->view('tracking/trackingsa_info', $data));

		} else {
			return new Action('error/not_found');
		}
	}
	public function deltio() {
		//http://localhost/tracking.gr/index.php?route=tracking/trackingsa/deltio&track_id_group=7

		#build url for pagination and breadcrumbs
		$url = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}
		
		if (isset($this->request->get['filter_track_group_id'])) {
			$url .= '&filter_track_group_id=' . $this->request->get['filter_track_group_id'];
		}

		if (isset($this->request->get['filter_customer_id_from'])) {
			$url .= '&filter_customer_id_from=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_from'], ENT_QUOTES, 'UTF-8'));
		}
		
		if (isset($this->request->get['filter_customer_id_to'])) {
			$url .= '&filter_customer_id_to=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_to'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_metaforeas_id'])) {
			$url .= '&filter_metaforeas_id=' . $this->request->get['filter_metaforeas_id'];
		}

		if (isset($this->request->get['filter_track_status_id'])) {
			$url .= '&filter_track_status_id=' . $this->request->get['filter_track_status_id'];
		}
	
		if (isset($this->request->get['filter_track_group_status_id'])) {
			$url .= '&filter_track_group_status_id=' . $this->request->get['filter_track_group_status_id'];
		}

		if (isset($this->request->get['filter_date_added'])) {
			$url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
		}

		if (isset($this->request->get['filter_date_modified'])) {
			$url .= '&filter_date_modified=' . $this->request->get['filter_date_modified'];
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}
		
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('tracking/home', '', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('Επιστροφή Λίστα Αποστολών'),
			'href' => $this->url->link('tracking/trackingsa',  $url, true)
		);
		
		$this->load->model('tracking/trackingsa');
		$this->load->language('tracking/trackingsa');
		if (isset($this->request->get['track_id_group'])) {
			$track_id_group = $this->request->get['track_id_group'];
		} else {
			$track_id_group = 0;
		}
		
		$this->document->setTitle($this->language->get('heading_title'));
		$data['tracking_info'] = $this->model_tracking_trackingsa->getTrackingFullInfo($track_id_group);
		$data['print_pdf_url'] =$this->url->link('tracking/trackingsa/printpdf','track_id_group='.$track_id_group,true); 
		$data['analytiko_istoriko'] =$this->url->link('tracking/trackingsa/analytiko_istoriko','track_id_group='.$track_id_group,true);
		$data['link_courier'] =$this->url->link('tracking/trackingsa/analytiko_istoriko','track_id_group='.$track_id_group,true);
		//var_dump($data['tracking_info']);exit;
		$data['link_courier'] = '';
		$data['voucher_couriers'] =array();
		foreach($data['tracking_info']['details'] as $item){
			if (!empty($item['voucher_courier']))
			{
				$data['voucher_couriers'][] = array(	'voucher'=>$item['voucher_courier'],
														'track_id'=>$item['track_id'],
														'link_courier'=>$data['tracking_info']['master']['metaforeas_track_url'].$item['voucher_courier'],
												);
			}
		}
		//var_dump($data['voucher_couriers']);exit;
		/*if ($data['tracking_info']['master']['metaforeas_id'] ==3 ){
			$data['link_courier'] = 'https://www.taxydromiki.gr/track/' .$voucher_courier;
		}elseif ($data['tracking_info']['master']['metaforeas_id'] ==2 ){
			$data['link_courier'] = 'https://track.glmetaforiki.gr/TransactionTracking?id=' .$voucher_courier;
		}*/
		$data['header'] = $this->load->controller('common/header');
		$data['footer'] = $this->load->controller('common/footer');
		$this->response->setOutput($this->load->view('tracking/trackingsa_deltio', $data));
	}
	
	
	public function exportExcelDetails() {
	
		require_once(DIR_SYSTEM . 'library/excel/PHPExcel.php');
		set_time_limit( 0 );
		
		$this->load->language('tracking/trackingsa');
		$this->load->model('tracking/trackingsa');

		if (isset($this->request->get['filter_track_id'])) {
			$filter_track_id = $this->request->get['filter_track_id'];
		} else {
			$filter_track_id = '';
		}

		if (isset($this->request->get['filter_track_group_id'])) {
			$filter_track_group_id = $this->request->get['filter_track_group_id'];
		} else {
			$filter_track_group_id = '';
		}

		if (isset($this->request->get['filter_customer_id_to'])) {
			$filter_customer_id_to = $this->request->get['filter_customer_id_to'];
		} else {
			$filter_customer_id_to = '';
		}

		if (isset($this->request->get['filter_customer_id_from'])) {
			$filter_customer_id_from = $this->request->get['filter_customer_id_from'];
		} else {
			$filter_customer_id_from = '';
		}

		if (isset($this->request->get['filter_metaforeas_id'])) {
			$filter_metaforeas_id = $this->request->get['filter_metaforeas_id'];
		} else {
			$filter_metaforeas_id = '';
		}

		if (isset($this->request->get['filter_track_status_id_final'])) {
			$filter_track_status_id_final = $this->request->get['filter_track_status_id_final'];
		} else {
			$filter_track_status_id_final = '';
		}

		if (isset($this->request->get['filter_track_status_id']) && $this->request->get['filter_track_status_id'] != '') {
			$filter_track_status_id = explode(',', $this->request->get['filter_track_status_id']);
		} else {
			$filter_track_status_id = '';
		}

		if (isset($this->request->get['filter_track_group_status_id']) && $this->request->get['filter_track_group_status_id'] != '') {
			$filter_track_group_status_id = explode(',', $this->request->get['filter_track_group_status_id']);
		} else {
			$filter_track_group_status_id = '';
		}

		if (isset($this->request->get['filter_date_added_from'])) {
			$filter_date_added_from = $this->request->get['filter_date_added_from'];
		} else {
			$filter_date_added_from = '';
		}

		if (isset($this->request->get['filter_date_added_to'])) {
			$filter_date_added_to = $this->request->get['filter_date_added_to'];
		} else {
			$filter_date_added_to = '';
		}

		if (isset($this->request->get['filter_date_modified'])) {
			$filter_date_modified = $this->request->get['filter_date_modified'];
		} else {
			$filter_date_modified = '';
		}

		$filter_data = array(
			'filter_track_id'               => $filter_track_id,
			'filter_track_group_id'         => $filter_track_group_id,
			'filter_customer_id_to'         => $filter_customer_id_to,
			'filter_customer_id_from'       => $filter_customer_id_from,
			'filter_metaforeas_id'          => $filter_metaforeas_id,
			'filter_track_status_id_final'  => $filter_track_status_id_final,
			'filter_track_status_id'        => $filter_track_status_id,
			'filter_track_group_status_id'  => $filter_track_group_status_id,
			'filter_date_added_from'        => $filter_date_added_from,
			'filter_date_added_to'          => $filter_date_added_to,
			'filter_date_modified'          => $filter_date_modified
		);

		$results = $this->model_tracking_trackingsa->getTrackingDetails($filter_data);
		//var_dump($results);exit;
		$url = '';

		if ($filter_track_id !== '') {
			$url .= '&filter_track_id=' . urlencode($filter_track_id);
		}
		if ($filter_track_group_id !== '') {
			$url .= '&filter_track_group_id=' . urlencode($filter_track_group_id);
		}
		if ($filter_customer_id_to !== '') {
			$url .= '&filter_customer_id_to=' . urlencode($filter_customer_id_to);
		}
		if ($filter_customer_id_from !== '') {
			$url .= '&filter_customer_id_from=' . urlencode($filter_customer_id_from);
		}
		if ($filter_metaforeas_id !== '') {
			$url .= '&filter_metaforeas_id=' . urlencode($filter_metaforeas_id);
		}
		if ($filter_track_status_id_final !== '') {
			$url .= '&filter_track_status_id_final=' . urlencode($filter_track_status_id_final);
		}
		if ($filter_track_status_id !== '') {
			$url .= '&filter_track_status_id=' . urlencode(is_array($filter_track_status_id) ? implode(',', $filter_track_status_id) : $filter_track_status_id);
		}
		if ($filter_track_group_status_id !== '') {
			$url .= '&filter_track_group_status_id=' . urlencode(is_array($filter_track_group_status_id) ? implode(',', $filter_track_group_status_id) : $filter_track_group_status_id);
		}
		if ($filter_date_added_from !== '') {
			$url .= '&filter_date_added_from=' . urlencode($filter_date_added_from);
		}
		if ($filter_date_added_to !== '') {
			$url .= '&filter_date_added_to=' . urlencode($filter_date_added_to);
		}
		if ($filter_date_modified !== '') {
			$url .= '&filter_date_modified=' . urlencode($filter_date_modified);
		}

		$objPHPExcel = new PHPExcel();
		$filename = 'TrackingReport-' . date('Ymd-His') . '.xlsx';
		$objPHPExcel->getProperties()->setCreator(DOMAIN_NAME);
		$objPHPExcel->getProperties()->setTitle('Tracking Report ' . date('Y-m-d H:i:s'));
		$objPHPExcel->getProperties()->setSubject('Tracking Report');
		$objPHPExcel->getProperties()->setDescription('Tracking report export');
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle('Trackings');
		$finalData = array();

		$finalData[] = array(
			'track_id',
			'track_id_group',
			'track_status_id',
			'track_status_name',
			'track_group_status_id',
			'track_group_status_name',
			'customer_id_from',
			'customer_from',
			'customer_id_to',
			'customer_to',
			'metaforeas_id',
			'metaforeas_name',
			'barcode_scan',
			'topshop_doctrn_id',
			'aberon_wms_id',
			'voucher_courier',
			'voucher_zakcret',
			'date_added',
			'date_modified'
		);

		foreach ($results as $result) {
			$finalData[] = array(
				'track_id'                => isset($result['track_id']) ? $result['track_id'] : '',
				'track_id_group'          => isset($result['track_id_group']) ? $result['track_id_group'] : '',
				'track_status_id'         => isset($result['track_status_id']) ? $result['track_status_id'] : '',
				'track_status_name'       => isset($result['track_status_name']) ? $result['track_status_name'] : '',
				'track_group_status_id'   => isset($result['track_group_status_id']) ? $result['track_group_status_id'] : '',
				'track_group_status_name' => isset($result['track_group_status_name']) ? $result['track_group_status_name'] : '',
				'customer_id_from'        => isset($result['customer_id_from']) ? $result['customer_id_from'] : '',
				'customer_from'           => isset($result['customer_from']) ? $result['customer_from'] : '',
				'customer_id_to'          => isset($result['customer_id_to']) ? $result['customer_id_to'] : '',
				'customer_to'             => isset($result['customer_to']) ? $result['customer_to'] : '',
				'metaforeas_id'           => isset($result['metaforeas_id']) ? $result['metaforeas_id'] : '',
				'metaforeas_name'         => isset($result['metaforeas_name']) ? $result['metaforeas_name'] : '',
				'barcode_scan'            => isset($result['barcode_scan']) ? $result['barcode_scan'] : '',
				'topshop_doctrn_id'       => isset($result['topshop_doctrn_id']) ? $result['topshop_doctrn_id'] : '',
				'aberon_wms_id'           => isset($result['aberon_wms_id']) ? $result['aberon_wms_id'] : '',
				'voucher_courier'         => isset($result['voucher_courier']) ? $result['voucher_courier'] : '',
				'voucher_zakcret'         => isset($result['voucher_zakcret']) ? $result['voucher_zakcret'] : '',
				'date_added'              => isset($result['date_added']) ? $result['date_added'] : '',
				'date_modified'           => isset($result['date_modified']) ? $result['date_modified'] : ''
			);
		}

		$objPHPExcel->getActiveSheet()->fromArray($finalData, null, 'A1');
		while (ob_get_level()) {
			ob_end_clean();
		}
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Transfer-Encoding: binary');
		header('Cache-Control: max-age=0');
		header('Pragma: public');
		header('Expires: 0');
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save('php://output');
		exit;
	}
	
	public function exportExcelGL() {
	
		require_once(DIR_SYSTEM . 'library/excel/PHPExcel.php');
		set_time_limit( 0 );
		
		$this->load->language('tracking/trackingsa');
		$this->load->model('tracking/trackingsa');

		if (isset($this->request->get['filter_track_id'])) {
			$filter_track_id = $this->request->get['filter_track_id'];
		} else {
			$filter_track_id = '';
		}

		if (isset($this->request->get['filter_track_group_id'])) {
			$filter_track_group_id = $this->request->get['filter_track_group_id'];
		} else {
			$filter_track_group_id = '';
		}

		if (isset($this->request->get['filter_customer_id_to'])) {
			$filter_customer_id_to = $this->request->get['filter_customer_id_to'];
		} else {
			$filter_customer_id_to = '';
		}

		if (isset($this->request->get['filter_customer_id_from'])) {
			$filter_customer_id_from = $this->request->get['filter_customer_id_from'];
		} else {
			$filter_customer_id_from = '';
		}

		if (isset($this->request->get['filter_metaforeas_id'])) {
			$filter_metaforeas_id = $this->request->get['filter_metaforeas_id'];
		} else {
			$filter_metaforeas_id = '';
		}

		if (isset($this->request->get['filter_track_status_id_final'])) {
			$filter_track_status_id_final = $this->request->get['filter_track_status_id_final'];
		} else {
			$filter_track_status_id_final = '';
		}

		if (isset($this->request->get['filter_track_status_id']) && $this->request->get['filter_track_status_id'] != '') {
			$filter_track_status_id = explode(',', $this->request->get['filter_track_status_id']);
		} else {
			$filter_track_status_id = '';
		}

		if (isset($this->request->get['filter_track_group_status_id']) && $this->request->get['filter_track_group_status_id'] != '') {
			$filter_track_group_status_id = explode(',', $this->request->get['filter_track_group_status_id']);
		} else {
			$filter_track_group_status_id = '';
		}

		if (isset($this->request->get['filter_date_added_from'])) {
			$filter_date_added_from = $this->request->get['filter_date_added_from'];
		} else {
			$filter_date_added_from = '';
		}

		if (isset($this->request->get['filter_date_added_to'])) {
			$filter_date_added_to = $this->request->get['filter_date_added_to'];
		} else {
			$filter_date_added_to = '';
		}

		if (isset($this->request->get['filter_date_modified'])) {
			$filter_date_modified = $this->request->get['filter_date_modified'];
		} else {
			$filter_date_modified = '';
		}

		$filter_data = array(
			'filter_track_id'               => $filter_track_id,
			'filter_track_group_id'         => $filter_track_group_id,
			'filter_customer_id_to'         => $filter_customer_id_to,
			'filter_customer_id_from'       => $filter_customer_id_from,
			'filter_metaforeas_id'          => $filter_metaforeas_id,
			'filter_track_group_status_id'  => $filter_track_group_status_id,
			'filter_date_added_from'        => $filter_date_added_from,
			'filter_date_added_to'          => $filter_date_added_to,
			'filter_date_modified'          => $filter_date_modified
		);

		$results = $this->model_tracking_trackingsa->trackingFromGL($filter_data);
		//var_dump($results);exit;
		$url = '';

		if ($filter_track_id !== '') {
			$url .= '&filter_track_id=' . urlencode($filter_track_id);
		}
		if ($filter_track_group_id !== '') {
			$url .= '&filter_track_group_id=' . urlencode($filter_track_group_id);
		}
		if ($filter_customer_id_to !== '') {
			$url .= '&filter_customer_id_to=' . urlencode($filter_customer_id_to);
		}
		if ($filter_customer_id_from !== '') {
			$url .= '&filter_customer_id_from=' . urlencode($filter_customer_id_from);
		}
		if ($filter_metaforeas_id !== '') {
			$url .= '&filter_metaforeas_id=' . urlencode($filter_metaforeas_id);
		}
		if ($filter_track_status_id_final !== '') {
			$url .= '&filter_track_status_id_final=' . urlencode($filter_track_status_id_final);
		}
		if ($filter_track_status_id !== '') {
			$url .= '&filter_track_status_id=' . urlencode(is_array($filter_track_status_id) ? implode(',', $filter_track_status_id) : $filter_track_status_id);
		}
		if ($filter_track_group_status_id !== '') {
			$url .= '&filter_track_group_status_id=' . urlencode(is_array($filter_track_group_status_id) ? implode(',', $filter_track_group_status_id) : $filter_track_group_status_id);
		}
		if ($filter_date_added_from !== '') {
			$url .= '&filter_date_added_from=' . urlencode($filter_date_added_from);
		}
		if ($filter_date_added_to !== '') {
			$url .= '&filter_date_added_to=' . urlencode($filter_date_added_to);
		}
		if ($filter_date_modified !== '') {
			$url .= '&filter_date_modified=' . urlencode($filter_date_modified);
		}

		$objPHPExcel = new PHPExcel();
		$filename = 'TrackingReportGL-' . date('Ymd-His') . '.xlsx';
		$objPHPExcel->getProperties()->setCreator(DOMAIN_NAME);
		$objPHPExcel->getProperties()->setTitle('Tracking Report GL status(35)' . date('Y-m-d H:i:s'));
		$objPHPExcel->getProperties()->setSubject('Tracking Report GL status(35)');
		$objPHPExcel->getProperties()->setDescription('Tracking Report GL');
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle('Trackings');
		$finalData = array();

		$finalData[] = array(
			'track_id',
			'track_id_group',
			'track_status_id',
			'track_status_name',
			'track_group_status_id',
			'track_group_status_name',
			'customer_id_from',
			'customer_from',
			'customer_id_to',
			'customer_to',
			'metaforeas_id',
			'metaforeas_name',
			'barcode_scan',
			'topshop_doctrn_id',
			'aberon_wms_id',
			'voucher_courier',
			'voucher_zakcret',
			'date_added',
			'date_modified'
		);

		foreach ($results as $result) {
			$finalData[] = array(
				'track_id'                => isset($result['track_id']) ? $result['track_id'] : '',
				'track_id_group'          => isset($result['track_id_group']) ? $result['track_id_group'] : '',
				'track_status_id'         => isset($result['track_status_id']) ? $result['track_status_id'] : '',
				'track_status_name'       => isset($result['track_status_name']) ? $result['track_status_name'] : '',
				'track_group_status_id'   => isset($result['track_group_status_id']) ? $result['track_group_status_id'] : '',
				'track_group_status_name' => isset($result['track_group_status_name']) ? $result['track_group_status_name'] : '',
				'customer_id_from'        => isset($result['customer_id_from']) ? $result['customer_id_from'] : '',
				'customer_from'           => isset($result['customer_from']) ? $result['customer_from'] : '',
				'customer_id_to'          => isset($result['customer_id_to']) ? $result['customer_id_to'] : '',
				'customer_to'             => isset($result['customer_to']) ? $result['customer_to'] : '',
				'metaforeas_id'           => isset($result['metaforeas_id']) ? $result['metaforeas_id'] : '',
				'metaforeas_name'         => isset($result['metaforeas_name']) ? $result['metaforeas_name'] : '',
				'barcode_scan'            => isset($result['barcode_scan']) ? $result['barcode_scan'] : '',
				'topshop_doctrn_id'       => isset($result['topshop_doctrn_id']) ? $result['topshop_doctrn_id'] : '',
				'aberon_wms_id'           => isset($result['aberon_wms_id']) ? $result['aberon_wms_id'] : '',
				'voucher_courier'         => isset($result['voucher_courier']) ? $result['voucher_courier'] : '',
				'voucher_zakcret'         => isset($result['voucher_zakcret']) ? $result['voucher_zakcret'] : '',
				'date_added'              => isset($result['date_added']) ? $result['date_added'] : '',
				'date_modified'           => isset($result['date_modified']) ? $result['date_modified'] : ''
			);
		}

		$objPHPExcel->getActiveSheet()->fromArray($finalData, null, 'A1');
		while (ob_get_level()) {
			ob_end_clean();
		}
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Transfer-Encoding: binary');
		header('Cache-Control: max-age=0');
		header('Pragma: public');
		header('Expires: 0');
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save('php://output');
		exit;
	}
	public function exportExcelHubHistory() {

		require_once(DIR_SYSTEM . 'library/excel/PHPExcel.php');
		set_time_limit( 0 );

		$this->load->language('tracking/trackingsa');
		$this->load->model('tracking/trackingsa');

		if (isset($this->request->get['filter_track_id'])) {
			$filter_track_id = $this->request->get['filter_track_id'];
		} else {
			$filter_track_id = '';
		}

		if (isset($this->request->get['filter_track_group_id'])) {
			$filter_track_group_id = $this->request->get['filter_track_group_id'];
		} else {
			$filter_track_group_id = '';
		}

		if (isset($this->request->get['filter_customer_id_to'])) {
			$filter_customer_id_to = $this->request->get['filter_customer_id_to'];
		} else {
			$filter_customer_id_to = '';
		}

		if (isset($this->request->get['filter_customer_id_from'])) {
			$filter_customer_id_from = $this->request->get['filter_customer_id_from'];
		} else {
			$filter_customer_id_from = '';
		}

		if (isset($this->request->get['filter_metaforeas_id'])) {
			$filter_metaforeas_id = $this->request->get['filter_metaforeas_id'];
		} else {
			$filter_metaforeas_id = '';
		}

		if (isset($this->request->get['filter_track_status_id_final'])) {
			$filter_track_status_id_final = $this->request->get['filter_track_status_id_final'];
		} else {
			$filter_track_status_id_final = '';
		}

		if (isset($this->request->get['filter_track_status_id']) && $this->request->get['filter_track_status_id'] != '') {
			$filter_track_status_id = explode(',', $this->request->get['filter_track_status_id']);
		} else {
			$filter_track_status_id = '';
		}

		if (isset($this->request->get['filter_track_group_status_id']) && $this->request->get['filter_track_group_status_id'] != '') {
			$filter_track_group_status_id = explode(',', $this->request->get['filter_track_group_status_id']);
		} else {
			$filter_track_group_status_id = '';
		}

		if (isset($this->request->get['filter_date_added_from'])) {
			$filter_date_added_from = $this->request->get['filter_date_added_from'];
		} else {
			$filter_date_added_from = '';
		}

		if (isset($this->request->get['filter_date_added_to'])) {
			$filter_date_added_to = $this->request->get['filter_date_added_to'];
		} else {
			$filter_date_added_to = '';
		}

		if (isset($this->request->get['filter_date_modified'])) {
			$filter_date_modified = $this->request->get['filter_date_modified'];
		} else {
			$filter_date_modified = '';
		}

		$filter_data = array(
			'filter_track_id'               => $filter_track_id,
			'filter_track_group_id'         => $filter_track_group_id,
			'filter_customer_id_to'         => $filter_customer_id_to,
			'filter_customer_id_from'       => $filter_customer_id_from,
			'filter_metaforeas_id'          => $filter_metaforeas_id,
			'filter_track_group_status_id'  => $filter_track_group_status_id,
			'filter_date_added_from'        => $filter_date_added_from,
			'filter_date_added_to'          => $filter_date_added_to,
			'filter_date_modified'          => $filter_date_modified
		);

		$results = $this->model_tracking_trackingsa->trackingHubHistory($filter_data);

		$filename = 'TrackingReportHubHistory-' . date('Ymd-His') . '.xlsx';
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator(DOMAIN_NAME);
		$objPHPExcel->getProperties()->setTitle('Tracking Report Hub History' . date('Y-m-d H:i:s'));
		$objPHPExcel->getProperties()->setSubject('Tracking Report Hub History');
		$objPHPExcel->getProperties()->setDescription('Tracking report export');
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle('Trackings');
		$finalData = array();

		$finalData[] = array(
			'track_id',
			'track_id_group',
			'customer_from',
			'customer_to',
			'metaforeas_name',
			'barcode_scan',
			'topshop_doctrn_id',
			'voucher_courier',
			'voucher_zakcret',
			'next_stage_voucher',
			'next_stage_group_id',
			'date_added'
		);

		foreach ($results as $result) {
			$finalData[] = array(
				'track_id'                => isset($result['track_id']) ? $result['track_id'] : '',
				'track_id_group'          => isset($result['track_id_group']) ? $result['track_id_group'] : '',
				'customer_from'           => isset($result['customer_from']) ? $result['customer_from'] : '',
				'customer_to'             => isset($result['customer_to']) ? $result['customer_to'] : '',
				'metaforeas_name'         => isset($result['metaforeas_name']) ? $result['metaforeas_name'] : '',
				'barcode_scan'            => isset($result['barcode_scan']) ? $result['barcode_scan'] : '',
				'topshop_doctrn_id'       => isset($result['topshop_doctrn_id']) ? $result['topshop_doctrn_id'] : '',
				'voucher_courier'         => isset($result['voucher_courier']) ? $result['voucher_courier'] : '',
				'voucher_zakcret'         => isset($result['voucher_zakcret']) ? $result['voucher_zakcret'] : '',
				'next_stage_voucher'      => isset($result['next_stage_voucher']) ? $result['next_stage_voucher'] : '',
				'next_stage_group_id'     => isset($result['next_stage_group_id']) ? $result['next_stage_group_id'] : '',
				'date_added'              => isset($result['date_added']) ? $result['date_added'] : ''
			);
		}

		$objPHPExcel->getActiveSheet()->fromArray($finalData, null, 'A1');
		while (ob_get_level()) {
			ob_end_clean();
		}
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Transfer-Encoding: binary');
		header('Cache-Control: max-age=0');
		header('Pragma: public');
		header('Expires: 0');
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save('php://output');
		exit;
	}

	public function exportExcelHub() {
	
		require_once(DIR_SYSTEM . 'library/excel/PHPExcel.php');
		set_time_limit( 0 );
		
		$this->load->language('tracking/trackingsa');
		$this->load->model('tracking/trackingsa');

		if (isset($this->request->get['filter_track_id'])) {
			$filter_track_id = $this->request->get['filter_track_id'];
		} else {
			$filter_track_id = '';
		}

		if (isset($this->request->get['filter_track_group_id'])) {
			$filter_track_group_id = $this->request->get['filter_track_group_id'];
		} else {
			$filter_track_group_id = '';
		}

		if (isset($this->request->get['filter_customer_id_to'])) {
			$filter_customer_id_to = $this->request->get['filter_customer_id_to'];
		} else {
			$filter_customer_id_to = '';
		}

		if (isset($this->request->get['filter_customer_id_from'])) {
			$filter_customer_id_from = $this->request->get['filter_customer_id_from'];
		} else {
			$filter_customer_id_from = '';
		}

		if (isset($this->request->get['filter_metaforeas_id'])) {
			$filter_metaforeas_id = $this->request->get['filter_metaforeas_id'];
		} else {
			$filter_metaforeas_id = '';
		}

		if (isset($this->request->get['filter_track_status_id_final'])) {
			$filter_track_status_id_final = $this->request->get['filter_track_status_id_final'];
		} else {
			$filter_track_status_id_final = '';
		}

		if (isset($this->request->get['filter_track_status_id']) && $this->request->get['filter_track_status_id'] != '') {
			$filter_track_status_id = explode(',', $this->request->get['filter_track_status_id']);
		} else {
			$filter_track_status_id = '';
		}

		if (isset($this->request->get['filter_track_group_status_id']) && $this->request->get['filter_track_group_status_id'] != '') {
			$filter_track_group_status_id = explode(',', $this->request->get['filter_track_group_status_id']);
		} else {
			$filter_track_group_status_id = '';
		}

		if (isset($this->request->get['filter_date_added_from'])) {
			$filter_date_added_from = $this->request->get['filter_date_added_from'];
		} else {
			$filter_date_added_from = '';
		}

		if (isset($this->request->get['filter_date_added_to'])) {
			$filter_date_added_to = $this->request->get['filter_date_added_to'];
		} else {
			$filter_date_added_to = '';
		}

		if (isset($this->request->get['filter_date_modified'])) {
			$filter_date_modified = $this->request->get['filter_date_modified'];
		} else {
			$filter_date_modified = '';
		}

		$filter_data = array(
			'filter_track_id'               => $filter_track_id,
			'filter_track_group_id'         => $filter_track_group_id,
			'filter_customer_id_to'         => $filter_customer_id_to,
			'filter_customer_id_from'       => $filter_customer_id_from,
			'filter_metaforeas_id'          => $filter_metaforeas_id,
			'filter_track_group_status_id'  => $filter_track_group_status_id,
			'filter_date_added_from'        => $filter_date_added_from,
			'filter_date_added_to'          => $filter_date_added_to,
			'filter_date_modified'          => $filter_date_modified
		);

		$results = $this->model_tracking_trackingsa->trackingFromHub($filter_data);
		//var_dump($results);exit;
		$url = '';

		if ($filter_track_id !== '') {
			$url .= '&filter_track_id=' . urlencode($filter_track_id);
		}
		if ($filter_track_group_id !== '') {
			$url .= '&filter_track_group_id=' . urlencode($filter_track_group_id);
		}
		if ($filter_customer_id_to !== '') {
			$url .= '&filter_customer_id_to=' . urlencode($filter_customer_id_to);
		}
		if ($filter_customer_id_from !== '') {
			$url .= '&filter_customer_id_from=' . urlencode($filter_customer_id_from);
		}
		if ($filter_metaforeas_id !== '') {
			$url .= '&filter_metaforeas_id=' . urlencode($filter_metaforeas_id);
		}
		if ($filter_track_status_id_final !== '') {
			$url .= '&filter_track_status_id_final=' . urlencode($filter_track_status_id_final);
		}
		if ($filter_track_status_id !== '') {
			$url .= '&filter_track_status_id=' . urlencode(is_array($filter_track_status_id) ? implode(',', $filter_track_status_id) : $filter_track_status_id);
		}
		if ($filter_track_group_status_id !== '') {
			$url .= '&filter_track_group_status_id=' . urlencode(is_array($filter_track_group_status_id) ? implode(',', $filter_track_group_status_id) : $filter_track_group_status_id);
		}
		if ($filter_date_added_from !== '') {
			$url .= '&filter_date_added_from=' . urlencode($filter_date_added_from);
		}
		if ($filter_date_added_to !== '') {
			$url .= '&filter_date_added_to=' . urlencode($filter_date_added_to);
		}
		if ($filter_date_modified !== '') {
			$url .= '&filter_date_modified=' . urlencode($filter_date_modified);
		}

		$objPHPExcel = new PHPExcel();
		$filename = 'TrackingReport-' . date('Ymd-His') . '.xlsx';
		$objPHPExcel->getProperties()->setCreator(DOMAIN_NAME);
		$objPHPExcel->getProperties()->setTitle('Tracking Report ' . date('Y-m-d H:i:s'));
		$objPHPExcel->getProperties()->setSubject('Tracking Report');
		$objPHPExcel->getProperties()->setDescription('Tracking report export');
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle('Trackings');
		$finalData = array();

		$finalData[] = array(
			'track_id',
			'track_id_group',
			'track_status_id',
			'track_status_name',
			'track_group_status_id',
			'track_group_status_name',
			'customer_id_from',
			'customer_from',
			'customer_id_to',
			'customer_to',
			'metaforeas_id',
			'metaforeas_name',
			'barcode_scan',
			'topshop_doctrn_id',
			'aberon_wms_id',
			'voucher_courier',
			'voucher_zakcret',
			'date_added',
			'date_modified'
		);

		foreach ($results as $result) {
			$finalData[] = array(
				'track_id'                => isset($result['track_id']) ? $result['track_id'] : '',
				'track_id_group'          => isset($result['track_id_group']) ? $result['track_id_group'] : '',
				'track_status_id'         => isset($result['track_status_id']) ? $result['track_status_id'] : '',
				'track_status_name'       => isset($result['track_status_name']) ? $result['track_status_name'] : '',
				'track_group_status_id'   => isset($result['track_group_status_id']) ? $result['track_group_status_id'] : '',
				'track_group_status_name' => isset($result['track_group_status_name']) ? $result['track_group_status_name'] : '',
				'customer_id_from'        => isset($result['customer_id_from']) ? $result['customer_id_from'] : '',
				'customer_from'           => isset($result['customer_from']) ? $result['customer_from'] : '',
				'customer_id_to'          => isset($result['customer_id_to']) ? $result['customer_id_to'] : '',
				'customer_to'             => isset($result['customer_to']) ? $result['customer_to'] : '',
				'metaforeas_id'           => isset($result['metaforeas_id']) ? $result['metaforeas_id'] : '',
				'metaforeas_name'         => isset($result['metaforeas_name']) ? $result['metaforeas_name'] : '',
				'barcode_scan'            => isset($result['barcode_scan']) ? $result['barcode_scan'] : '',
				'topshop_doctrn_id'       => isset($result['topshop_doctrn_id']) ? $result['topshop_doctrn_id'] : '',
				'aberon_wms_id'           => isset($result['aberon_wms_id']) ? $result['aberon_wms_id'] : '',
				'voucher_courier'         => isset($result['voucher_courier']) ? $result['voucher_courier'] : '',
				'voucher_zakcret'         => isset($result['voucher_zakcret']) ? $result['voucher_zakcret'] : '',
				'date_added'              => isset($result['date_added']) ? $result['date_added'] : '',
				'date_modified'           => isset($result['date_modified']) ? $result['date_modified'] : ''
			);
		}

		$objPHPExcel->getActiveSheet()->fromArray($finalData, null, 'A1');
		while (ob_get_level()) {
			ob_end_clean();
		}
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Transfer-Encoding: binary');
		header('Cache-Control: max-age=0');
		header('Pragma: public');
		header('Expires: 0');
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$objWriter->save('php://output');
		exit;
	}
}
