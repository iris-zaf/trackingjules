<?php
ini_set('memory_limit', '-1');	
require_once(DIR_SYSTEM . 'dompdf/autoload.inc.php');
use Dompdf\Dompdf;

class ControllerTrackingTrackingsa extends Controller {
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

		/*$url = '';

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
			$url .= '&filter_metaforeas_id=' . urlencode(html_entity_decode($this->request->get['filter_metaforeas_id'], ENT_QUOTES, 'UTF-8'));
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
		}*/
		$this->getList();
		//$this->response->redirect($this->url->link('tracking/trackingsa_list', $url, true));
	}
	
	protected function getList() {
		$this->load->model('account/customer');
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
		if (isset($this->request->get['filter_gl_problimatikes'])) {
			$filter_gl_problimatikes = $this->request->get['filter_gl_problimatikes'];
		} else {
			$filter_gl_problimatikes = '';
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
		
		if (isset($this->request->get['filter_topshop_doctrn_id'])) {
			$filter_topshop_doctrn_id = $this->request->get['filter_topshop_doctrn_id'];
		} else {
			$filter_topshop_doctrn_id = '';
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

		#build url for pagination and breadcrumbs
		$url = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}
		
		if (isset($this->request->get['filter_track_group_id'])) {
			$url .= '&filter_track_group_id=' . $this->request->get['filter_track_group_id'];
		}
		if (isset($this->request->get['filter_gl_problimatikes'])) {
			$url .= '&filter_gl_problimatikes=' . $this->request->get['filter_gl_problimatikes'];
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
			'filter_track_id'        	=> $filter_track_id,
			'filter_gl_problimatikes'   => $filter_gl_problimatikes,
			'filter_track_group_id'     => $filter_track_group_id,
			'filter_customer_id_from'	=> $filter_customer_id_from,
			'filter_customer_id_to'	    => $filter_customer_id_to,
			'filter_metaforeas_id'	    => $filter_metaforeas_id,
			'filter_track_status_id' 	=> $filter_track_status_id,
			'filter_track_group_status_id' 	=> $filter_track_group_status_id,
			'filter_topshop_doctrn_id' 	=> $filter_topshop_doctrn_id,
			'filter_date_added_from'    => $filter_date_added_from,
			'filter_date_added_to'     	=> $filter_date_added_to,
			'filter_date_modified'   	=> $filter_date_modified,
			'sort'                   	=> $sort,
			'order'                  	=> $order,
			'start'                  	=> ($page - 1) * $this->config->get('config_limit_admin'),
			'limit'                  	=> $this->config->get('config_limit_admin')
		);

		$tracking_total = $this->model_tracking_trackingsa->getTotalTrackingDetails($filter_data);
		//var_dump($tracking_total);exit;
		$results = $this->model_tracking_trackingsa->getTrackingDetails($filter_data);
		//var_dump($results);exit;
		
		
		foreach ($results as $result) {
		
			//if its logged in
			$logged_topshop_store_id = null;
			if ($this->customer->isLogged()) {
				$logged_topshop_store_id = $this->model_account_customer
					->getTopshopStoreId($this->customer->getId());
			}
		
			if ($this->customer->isLogged() && $result['track_status_id'] < 20) {
				$delete_url = $this->url->link('tracking/trackingsa/delete',  'track_id=' . $result['track_id'] . $url, true);
			} else {
				$delete_url = '';
			}
			$is_owner = false;
			
			if ($this->customer->isLogged() && $result['track_status_id'] < 20) {
				$edit_url = $this->url->link('tracking/apostoles',  'track_id_group=' . $result['track_id_group'] . $url, true);
				//var_dump($logged_topshop_store_id,$result['branch_id_from']  );exit;
				if($logged_topshop_store_id == $result['topshop_store_id'] && $logged_topshop_store_id !== null)
					
				{
					$is_owner = true;
				}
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
				'topshop_store_id'		 => $result['topshop_store_id'],
				'metaforeas_id'    		=> $result['metaforeas_id'],
				'metaforeas_name'   	=> $result['metaforeas_name'],
				'barcode_scan'		 	=> $result['barcode_scan'],
				'topshop_doctrn_id' 	=> $result['topshop_doctrn_id'],
				'ap_xwros_from' 		=> $result['ap_xwros_from'],
				'aberon_wms_id' 		=> $result['aberon_wms_id'],
				'voucher_courier' 	=> (!empty($result['new_courier_voucher']) ? $result['new_courier_voucher'] : $result['voucher_courier']),
				'voucher_zakcret'  		=> $result['voucher_zakcret'],
				'date_added'    		=> date($this->language->get('datetime_format'), strtotime($result['date_added'])),

				'analytiko_istoriko_link'	=> $this->url->link('tracking/trackingsa/analytiko_istoriko',  '&track_id_group=' . $result['track_id_group'] . $url, true),
				'track_id_group_deltio_link'=> $this->url->link('tracking/trackingsa/deltio',  '&track_id_group=' . $result['track_id_group'] . $url, true),
				'can_edit'        		 => $is_owner,
				'delete_url'        	=> $delete_url,
				'edit_url'        		=> $edit_url,
				'view'          		=> $this->url->link('tracking/trackingsa/info',  '&track_id=' . $result['track_id'] . $url, true),
				
			);
		}
		//var_dump($data['trackings']);exit;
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
		$data['pending_tracks'] =$this->url->link('tracking/trackingsa/pending_tracks',true); 
		#build url for pagination 
		$url = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}
		
		if (isset($this->request->get['filter_track_group_id'])) {
			$url .= '&filter_track_group_id=' . $this->request->get['filter_track_group_id'];
		}
		
		if (isset($this->request->get['filter_gl_problimatikes'])) {
			$url .= '&filter_gl_problimatikes=' . $this->request->get['filter_gl_problimatikes'];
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
//var_dump($data['results']);exit;
		$data['filter_track_group_id'] 		= $filter_track_group_id;
		$data['filter_track_id'] 			= $filter_track_id;
		$data['filter_gl_problimatikes'] 	= $filter_gl_problimatikes;
		$data['filter_metaforeas_id'] 		= $filter_metaforeas_id;
		$data['filter_customer_id_from'] 	= $filter_customer_id_from;
		$data['filter_customer_id_to'] 		= $filter_customer_id_to;
		$data['filter_topshop_doctrn_id'] 	= $filter_topshop_doctrn_id;
		$data['filter_track_status_id'] 	= $filter_track_status_id;
		$data['filter_track_group_status_id']= $filter_track_group_status_id;
		$data['filter_date_added_from'] 	= $filter_date_added_from;
		$data['filter_date_added_to'] 		= $filter_date_added_to;
		$data['filter_date_modified'] 		= $filter_date_modified;

		$data['sort'] = $sort;
		$data['order'] = $order;
		
		#using for filter selected boxes
		$data['track_detail_statuses'] = $this->tracking->getTrackDetailsStatuses();
		$data['track_master_statuses'] = $this->tracking->getTrackMasterStatuses();
		$data['metaforeis'] = $this->tracking->getMetaforeis();
		$data['customers'] = $this->tracking->getCustomers();
		
		$data['header'] 	= $this->load->controller('common/header');
		//$data['column_left']= $this->load->controller('common/column_left');
		$data['footer'] 	= $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('tracking/trackingsa_list', $data));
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
			
			if (isset($this->request->get['filter_topshop_doctrn_id'])) {
				$url .= '&filter_topshop_doctrn_id=' . $this->request->get['filter_topshop_doctrn_id'];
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
			$data['date_modified'] = $tracking_detail_info['date_modified'];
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
		if (isset($this->request->get['track_id'])) {
			$track_id = $this->request->get['track_id'];
		} else {
			$track_id = 0;
		}
		
		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}
		
		if($this->customer->getGroupId() == 6 ){
			$data['is_admin'] = 1;
		}else{
			$data['is_admin'] = 0;
		}
		$data['domain_url'] = HTTPS_SERVER;
		$this->load->model('tracking/apostoles');
		$data['metaforeas'] = $this->model_tracking_apostoles->getMetaforeas();
		$data['select_hub_id_to'] = $this->model_tracking_apostoles->getCustomersHubForDropdown();
		//var_dump($data['customers_to']);exit;
		$this->document->setTitle($this->language->get('heading_title'));
		$data['tracking_info'] = $this->model_tracking_trackingsa->getTrackingFullInfo($track_id_group);
		
		$data['allow_eshop']  = 0;
		if($data['tracking_info']['details'][0]['customer_id_to'] == 47){
			$data['allow_eshop'] = 1;
		}
		//var_dump($allow_eshop);exit;
		$data['must_create_master_voucher'] = count($data['tracking_info']['details']);
		$data['print_pdf_url'] =$this->url->link('tracking/trackingsa/printpdf','track_id_group='.$track_id_group,true); 
		$data['print_pdf_preview'] =$this->url->link('tracking/trackingsa/printpdf','track_id_group='.$track_id_group.'&pdf=1',true); 
		if($this->customer->getGroupId() == 6 ){
			$data['delete_only_admin'] =$this->url->link('tracking/trackingsa/delete_only_admin','track_id_group='.$track_id_group.'&pdf=1',true); 
		}
		$data['print_track_pdf_url'] =$this->url->link('tracking/trackingsa/printrackpdf','track_id='.$track_id,true); 
		$data['analytiko_istoriko'] =$this->url->link('tracking/trackingsa/analytiko_istoriko','track_id_group='.$track_id_group,true);
		
		$data['is_super'] = 0;
		 
		$check_gia_super = $this->db->query("SELECT COUNT(*) AS total FROM oc_track_details           
            WHERE track_id_group = '".$track_id_group."' AND no_api > 2")->row;
		if(	isset($check_gia_super['total']) && !empty($check_gia_super['total'])){ 
			$data['is_super']=1;
		}

		//var_dump($data['is_super']);exit;
		//mega_voucher_print_new_mega malakies me HB
		
		if ($data['is_super']==1)
		{
			if($this->customer->getGroupId() == 4 ){
				$data['super_mega_master_hub'] =$this->url->link('tracking/trackingsa/super_mega_master_hub','track_id_group='.$track_id_group.'&hub=1',true);
			}else{
				$data['super_mega_master_hub'] =$this->url->link('tracking/trackingsa/super_mega_master_hub','track_id_group='.$track_id_group,true);
			}
			if (isset($this->request->get['pdf']))
			{
				$data['super_mega_voucher_print'] = $this->url->link('tracking/trackingsa/super_mega_voucher_print','track_id_group='.$track_id_group.'&pdf=1',true);
			}else{
				$data['super_mega_voucher_print'] = $this->url->link('tracking/trackingsa/super_mega_voucher_print','track_id_group='.$track_id_group,true);
			}
		}else{
			if($this->customer->getGroupId() == 4 )
			{
				$data['new_mega_master_hub'] =$this->url->link('tracking/trackingsa/new_mega_master','track_id_group='.$track_id_group.'&hub=1',true);
			}else{
				$data['new_mega_master'] =$this->url->link('tracking/trackingsa/new_mega_master','track_id_group='.$track_id_group,true);
			}
			if (isset($this->request->get['pdf']))
			{
				$data['mega_voucher_print'] = $this->url->link('tracking/trackingsa/mega_voucher_print','track_id_group='.$track_id_group.'&pdf=1',true);
			}else{
				$data['mega_voucher_print'] = $this->url->link('tracking/trackingsa/mega_voucher_print','track_id_group='.$track_id_group,true);
			}
		}
		$data['link_courier'] =$this->url->link('tracking/trackingsa/analytiko_istoriko','track_id_group='.$track_id_group,true);
		
		
		
		$data['customer_group_id'] = (int)$this->customer->getGroupId();
		$data['customer_id'] = (int)$this->customer->getId();
		//var_dump($data['tracking_info'][0]['barcode_scan'] == $data['tracking_info'][0]['topshop_doctrn_id']);exit;
		//var_dump($data['tracking_info']['details'][0]['barcode_scan'] == $data['tracking_info']['details'][0]['topshop_doctrn_id']);exit;
		/*if ($data['tracking_info']['details'][0]['barcode_scan'] == $data['tracking_info']['details'][0]['topshop_doctrn_id'])
		{
			$data['tracking_info'] = $this->model_tracking_trackingsa->getTrackingFullInfoPacklist($track_id_group);
		}*/
		$data['link_courier'] = '';
		$data['voucher_couriers'] =array();
		if ($track_id_group==50024)
		{
			//var_dump($data['tracking_info']['details']);exit;
		}
		//var_dump($data['tracking_info']);exit;
		//var_dump($this->tracking->getMasterStatusNameById(150));exit;
		if (isset($data['tracking_info']['details']))
		{
			$allagi_metaforea_links = array();
			#briskoume tous allous metaforeis
			if ($data['tracking_info']['master']['metaforeas_id']==1)
			{
				$metaforeis_se = array(2,3,4,5);
			}
			if ($data['tracking_info']['master']['metaforeas_id']==2)
			{
				$metaforeis_se = array(1,3,4,5);
			}
			if ($data['tracking_info']['master']['metaforeas_id']==3)
			{
				$metaforeis_se = array(1,2,4,5);
			}
			if ($data['tracking_info']['master']['metaforeas_id']==4)
			{
				$metaforeis_se = array(1,2,3,5);
			}
			if ($data['tracking_info']['master']['metaforeas_id']==5)
			{
				$metaforeis_se = array(1,2,3,4);
			}
			$this->load->model('tracking/apostoles');
		
			foreach($data['tracking_info']['details'] as $index=>$item){
				
				
				if (isset($item["trans"][0]))
				{
					$trans_first = $item["trans"][0];
					$data['tracking_info']['details'][$index]['last_status'] = $trans_first["track_status_id"];
					$data['tracking_info']['details'][$index]['last_status_name'] = $trans_first["track_status_name"];
				
				}
				if ($item['track_id']=='52594')
				{
					//var_dump($item);exit;
					var_dump($item["trans"]);
				}
				//var_dump($metaforeis_se);exit;
				foreach ($metaforeis_se as $metaforeas_se)
				{
					if ($metaforeas_se==2 || $data['tracking_info']['master']['metaforeas_id']==2)
						continue;
					$metaforeas_name = $this->model_tracking_apostoles->getMetaforeaNameById($metaforeas_se);
					/*$allagi_metaforea_links[$item['track_id']]['link'][]= $this->url->link('tracking/trackingsa/printpdf','track_id='.$item['track_id'].'&metaforeas_apo='.$data['tracking_info']['master']['metaforeas_id'].'&metaforeas_se='.$metaforeas_se,true);
					$allagi_metaforea_links[$item['track_id']]['metaforeas_name'][]= $metaforeas_name;
					*/
					$data['tracking_info']['details'][$index]['allagi_metaforea_links'][] = array(
						'link'=>$this->url->link('tracking/trackingsa/changeMetaforea','barcode_scan='.$item['barcode_scan'].'&track_id_group='.$track_id_group.'&track_id='.$item['track_id'].'&metaforeas_apo='.$data['tracking_info']['master']['metaforeas_id'].'&metaforeas_se='.$metaforeas_se,true),
						'metaforeas_name'=>$metaforeas_name,
						
					);

				}
				
			}
			//var_dump($data['tracking_info']['details']);exit;
			//$data['show_repost'] = 0;
			foreach($data['tracking_info']['details'] as $item){
				
				if (!empty($item['voucher_courier']))
				{
					$data['voucher_couriers'][] = array(	'voucher'=>$item['voucher_courier'],
															'voucher_zakcret'=>$item['voucher_zakcret'],
															'track_id'=>$item['track_id'],
															'link_courier'=>$data['tracking_info']['master']['metaforeas_track_url'].$item['voucher_courier'],
															
													);
						$error_voucher_zakcret = $item['voucher_zakcret'] ?? '';

						if ($error_voucher_zakcret === 'GL-no voucher created' ||
							strpos($error_voucher_zakcret, 'Npgsql.PostgresException') !== false
						) 
						{
							$data['show_repost'] = 1;
						}
						
					//var_dump($data['show_repost']);exit;
					
				}
			}
		}
		if (isset($data['tracking_info']['master']))
		{
			$data['mega_voucher'] = $data['tracking_info']['master']['mega_voucher'];
		}else{
			$data['tracking_info']['master'] = null;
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
	
	public function delete_only_admin() {
	
	if (isset($this->request->get['track_id_group']) && !empty($this->request->get['track_id_group'])) 
	{

		$this->db->query("DELETE FROM oc_track_details_trans WHERE track_id_group = " . $this->request->get['track_id_group']);
		$this->db->query("DELETE FROM oc_track_details       WHERE track_id_group = " . $this->request->get['track_id_group']);
		$this->db->query("DELETE FROM oc_track_master_trans  WHERE track_id_group = " . $this->request->get['track_id_group']);
		$this->db->query("DELETE FROM oc_track_master        WHERE track_id_group = " . $this->request->get['track_id_group']);
	
		}
		
		$this->session->data['success'] = 'Η αποστολή με track_d_group ' .$this->request->get['track_id_group']. ' διαγράφηκε επιτυχώς.';
		$this->response->redirect($this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'], true));
  
	}
	public function voucherGenikiMetaforiki($voucher=0,$track_id=0,$track_id_group=0) 
	{	
		//var_dump('mesa voucherGLMetaforiki',$voucher,$track_id,$track_id_group);
		
		
		//exit;
		$this->load->model('tracking/trackingsa');
		
		$result = $this->tracking->callGenikiMetaforiki($voucher);
		
		
		
		$array['courier_response'] = $result;
	
		//var_dump($result);exit;
		$xml_string = $array['courier_response']['response'];

		// Use SimpleXML to interpret the XML string into a PHP object
		// We use LIBXML_NOCDATA to ensure CDATA sections are merged as text nodes
		$xml_object = simplexml_load_string($xml_string, "SimpleXMLElement", LIBXML_NOCDATA);

		if ($xml_object) {
			/*echo "#### Parsed XML Data:\n\n";
			// Now you can easily access XML elements like object properties
			echo "Status: **" . $xml_object->Status . "**\n";
			echo "First Checkpoint Status Code: **" . $xml_object->Checkpoints->Checkpoint[0]->StatusCode . "**\n";
			echo "Delivery Date: **" . $xml_object->DeliveryDate . "**\n\n";*/

			// You can also convert the XML object to a JSON string for easy viewing/beautification
			$xml_as_json = json_encode($xml_object, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
			/*echo "#### XML Converted to Pretty JSON:\n\n";
			echo "<pre>" . $xml_as_json . "</pre>";*/
			$array['courier_response']['pretty'] = $xml_as_json;
		} else {
			//echo "Failed to parse XML string.";
			$array['courier_response']['pretty'] = $array['courier_response'] ;
		}
		//exit;
		//var_dump($result);exit;
		if ($result['http_code'] == 200) 
		{
			$last_status = $this->tracking->getDetailCurrentStatus($track_id);
			
			if ($last_status['track_status_id'] != 200) 
			{
				$detail_trans_id = 0;
				$array['detail_response'] = '0';
				if (isset($result['departure_from_service']) && $result['departure_from_service'] && $track_id_group > 0 && $track_id > 0 &&  $last_status['track_status_id'] != 32  ) 
				{
					$detail_trans_id = $this->tracking->insertDetailHistory($track_id, $track_id_group, 32);
					$array['detail_response'] = '32';
				}
				if (($result['delivered'] > 2 || $result['delivered'] == 0)   && $track_id_group > 0 && $track_id > 0 &&  $last_status['track_status_id'] != 32) 
				{
					if ($result['departure_from_service'])
					{
						$detail_trans_id = $this->tracking->insertDetailHistory($track_id, $track_id_group, 32);
						$this->tracking->insertMasterHistory($track_id_group, 150, $detail_trans_id);
					}
					//$json['auto_update_message'] = 'Ενημερώθηκε το δελτίο #' . $track_id . ' σε status 32 (Παραλαβή από courier)';
				}
				if ($result['delivered'] == 1 && $track_id_group > 0 && $track_id > 0 &&  $last_status['track_status_id'] != 200)
				{
					//$detail_trans_id = $this->tracking->insertDetailHistory($track_id, $track_id_group, 200);
					$array['detail_response'] = '200';
					//$json['auto_update_message'] = 'Ενημερώθηκε το δελτίο #' . $track_id . ' σε status 200 (Παραλαβή)';
				}
				if ($result['delivered'] == 2 && $track_id_group > 0 && $track_id > 0) {
					$detail_trans_id = $this->tracking->insertDetailHistory($track_id, $track_id_group, 120);
					$array['detail_response'] = '120';
					//$json['auto_update_message'] = 'Ενημερώθηκε το δελτίο #' . $track_id . ' σε status 120 (Παραλαβή)';
				}
				
				#prepei na broume an exei oloklirwthei to master group
				$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($track_id_group);
				//var_dump($check_completed);exit;
				if ($check_completed == true )
				{
					#an nai tote oloklirwthike
					$this->tracking->insertMasterHistory($track_id_group, 200 , $detail_trans_id);
					$array['master_response'] = '200';
				}else{
					#an oxi tote Merikws ektelesmeni
					if ($array['detail_response']>0 && $detail_trans_id)
					{
						$this->tracking->insertMasterHistory($track_id_group, 150 , $detail_trans_id);
						$array['master_response'] = '150';
					}else{
						$array['master_response'] = '0';
					}
					
				}
				
			}else if ($last_status['track_status_id'] == 200)
			{
				$array['detail_response'] = '200';
			}
		
			
			return $array;
		}
	}
	
	public function voucherGLMetaforiki($voucher=0,$track_id=0,$track_id_group=0) 
	{
		//ATTENTION SOS voucher is voucher_zakcret ZKC-
		//var_dump('mesa voucherGLMetaforiki',$voucher,$track_id,$track_id_group);
		//mono otan einai ajax
		
			
		//string(24) "mesa voucherGLMetaforiki" string(9) "300485588" string(5) "53571" string(5) "50911"
	
		$this->load->model('tracking/trackingsa');
	
		$result = $this->tracking->callGLMetaforiki($voucher);

		$array['courier_response'] = $result;
		
		//var_dump($result);exit;
		if ($result['http_code'] == 200 ) 
		{
	
			$last_status = $this->tracking->getDetailCurrentStatus($track_id);
			//var_dump($last_status);exit;
			//if ($last_status['track_status_id'] != 200) 
			if ($last_status['track_status_id'] > 20) 
			{
				$detail_trans_id = 0;

				$sql = "SELECT * FROM oc_track_details WHERE track_id_group = '" . (int)$track_id_group . "'";
				$results_check = $this->db->query($sql)->rows;
				$array['detail_response'] = '0';
				//var_dump('edw');exit;
				
				
				if ($result['delivered'] ==  '5'  && $track_id_group > 0 && $track_id > 0 &&  $last_status['track_status_id'] != '35'){ 
					foreach ($results_check as $row) 
					{
						$voucher_courier = trim($row['voucher_courier']);
						
						$row_last_status = $this->tracking->getDetailCurrentStatus($row['track_id']);

						//var_dump($row_last_status);exit;
						if ($result['delivered'] == '5' && $track_id_group > 0 && $row['track_id'] > 0 && $row_last_status['track_status_id'] != '35') 
						{
							$pickup_date = null;
							//var_dump($result['response']['voucherInfos'][0]['date']);
							if (isset($result['response']['voucherInfos'][0]['date']) && !empty($result['response']['voucherInfos'][0]['date']))
							{
								// Μετατροπή της συμβολοσειράς σε timestamp και μετά μορφοποίηση σε Y-m-d H:i:s
								$pickup_date = date("Y-m-d H:i:s", strtotime($result['response']['voucherInfos'][0]['date']));

								//echo $pickup_date; exit;
							}
							//var_dump($row['track_id'], $track_id_group, 35,$pickup_date);exit;
							$detail_trans_id = $this->tracking->insertDetailHistory($row['track_id'], $track_id_group, 35,$pickup_date);
							$array['detail_response'] = '35';
						}

						if ($result['delivered'] == '2' && $track_id_group > 0 && $row['track_id'] > 0 && $row_last_status['track_status_id'] != '120') 
						{
							$detail_trans_id = $this->tracking->insertDetailHistory($row['track_id'], $track_id_group, 120);
							$array['detail_response'] = '120';
						}
						
						
					}
				}else{
					$sql = "SELECT * FROM oc_track_details WHERE track_id = '" . (int)$track_id . "'";
					
					$result_check = $this->db->query($sql)->row;
					
					if ($result_check)
					{
						$voucher_courier = trim($result_check['voucher_courier']);
						$this->db->query("REPLACE INTO `oc_track_gl_api`(`track_id`, `track_id_group`, `voucher_courier`, `voucher_zakcret`, `date_added`,delivered) VALUES ('".$result_check['track_id']."','". $track_id_group."','".$voucher_courier."','".$result_check['voucher_zakcret']."', NOW(),'".$result['delivered']."')");
						
					}
				}
				
				#prepei na broume an exei oloklirwthei to master group
				$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($track_id_group);
				//var_dump($check_completed);exit;
				if ($check_completed == true )
				{
				#an nai tote oloklirwthike
					$this->tracking->insertMasterHistory($track_id_group, 200 , $detail_trans_id);
					$array['master_response'] = '200';
				}else{
					#an oxi tote Merikws ektelesmeni
					if ($array['detail_response']>0 && $detail_trans_id)
					{
						$this->tracking->insertMasterHistory($track_id_group, 150 , $detail_trans_id);
						$array['master_response'] = '150';
					}else{
						$array['master_response'] = '0';
					}
					
				}
			}else if ($last_status['track_status_id'] == 200)
			{
				$array['detail_response'] = '200';
			}
		}
		return $array;
		
	}
	
	public function voucherCCMetaforiki($voucher=0,$track_id=0,$track_id_group=0) {
	
		//var_dump('mesa voucherCCMetaforiki',$voucher,$track_id,$track_id_group);
		//mono otan einai ajax
		
		
		$this->load->model('tracking/trackingsa');
		
		$result = $this->tracking->callCCMetaforiki($voucher);
		$array['courier_response'] = $result;
		
		if (isset($result['http_code']) && $result['http_code'] == 200) 
		{
			$last_status = $this->tracking->getDetailCurrentStatus($track_id);
			$detail_trans_id = 0;
			$array['detail_response'] = '0';
			//var_dump($last_status['track_status_id']);exit;
			if ($last_status['track_status_id'] != 200) 
			{
			
				if (($result['delivered'] > 2 || $result['delivered'] == 0)  && $track_id_group > 0 && $track_id > 0 &&  $last_status['track_status_id'] != 33) 
				{
			
					$detail_trans_id =$this->tracking->insertDetailHistory($track_id, $track_id_group, 33);
					
					$array['detail_response'] = '33';
					//$json['auto_update_message'] = 'Ενημερώθηκε το δελτίο #' . $track_id . ' σε status 32 (Παραλαβή από courier)';
				}
				if ($result['delivered'] == 1 && $track_id_group > 0 && $track_id > 0 &&  $last_status['track_status_id'] != 200)
				{
					//$detail_trans_id =$this->tracking->insertDetailHistory($track_id, $track_id_group, 200);
					$array['detail_response'] = '200';
					//$json['auto_update_message'] = 'Ενημερώθηκε το δελτίο #' . $track_id . ' σε status 200 (Παραλαβή)';
				}
				if ($result['delivered'] == 2 && $track_id_group > 0 && $track_id > 0) {
					$detail_trans_id =$this->tracking->insertDetailHistory($track_id, $track_id_group, 120);
					$array['detail_response'] = '120';
					//$json['auto_update_message'] = 'Ενημερώθηκε το δελτίο #' . $track_id . ' σε status 120 (Παραλαβή)';
				}
				
				#prepei na broume an exei oloklirwthei to master group
				$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($track_id_group);
				//var_dump($check_completed);exit;
				if ($check_completed == true )
				{
				#an nai tote oloklirwthike
					$this->tracking->insertMasterHistory($track_id_group, 200 , $detail_trans_id);
					$array['master_response'] = '200';
				}else
				{
					#an oxi tote Merikws ektelesmeni
					if ($array['detail_response']>0 && $detail_trans_id)
					{
						$this->tracking->insertMasterHistory($track_id_group, 150 , $detail_trans_id);
						$array['master_response'] = '150';
					}else{
						$array['master_response'] = '0';
					}
					
				}
			}else if ($last_status['track_status_id'] == 200)
			{
				$array['detail_response'] = '200';
			}
		}
		return $array;
		
		
	}
	
	public function oloklirosi_den_xrisimopoieitai() {
		$json = array();
		//var_dump($this->request->post);exit;
		if (!isset($this->request->post['track_id_group']) || empty($this->request->post['track_id_group'])) {
			$json['error'] = 'Δεν βρέθηκε track_id_group';
			
			return;
		}
		//var_dump($this->request->post);exit;
		$track_id_group = (int)$this->request->post['track_id_group'];
		foreach ($this->request->post["vouchers_data"] as $post)
		{
			//var_dump($post);exit;
			$response = $this->voucherGenikiMetaforiki_not_use($post['voucher'],$post['track_id'],$track_id_group);
		}
		/*$check_completed = $this->tracking->checkDetailsStatusParalifthikeAfter($track_id_group);

		if($check_completed){

			$this->tracking->insertMasterHistory($track_id_group, 200, 0);
	
			$json['success'] = 'Επιτυχής ενημέρωση track_id_group #' . $track_id_group . ' σε status "Ολοκληρώθηκε".';
			
		} else {
			$pending_details = $this->tracking->getPendingDetails($track_id_group);
			$pending_list = array();
			foreach ($pending_details as $pending_detail)
			{
				$pending_list[] = $pending_detail['barcode_scan'];
			}
			$json['error'] = 'Εκκρεμούν δελτία που δεν έχουν παραληφθεί: ' . implode(', ', $pending_list);

		}	*/	
		$this->response->addHeader('Content-Type: application/json; charset=utf-8');
		$this->response->setOutput(json_encode($json, JSON_UNESCAPED_UNICODE));
	}
	
	public function analytiko_istoriko() {
		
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
		$this->load->model('tracking/trackings');
		if (isset($this->request->get['track_id_group'])) {
			$track_id_group = (int)$this->request->get['track_id_group'];
		} else {
			$track_id_group = 0;
		}
	
		$this->document->setTitle($this->language->get('heading_title'));

		$data['tracking_info'] = $this->model_tracking_trackingsa->getTrackingFullInfo($track_id_group);
		
		$data['master_trans']  = $this->model_tracking_trackings->getTrackingMasterTrans($track_id_group);
//var_dump($data['master_trans']);exit;
		// header / footer
		$data['header'] = $this->load->controller('common/header');
		$data['footer'] = $this->load->controller('common/footer');

		// render twig
		$this->response->setOutput($this->load->view('tracking/tracking_istoriko', $data));
	}

	
	public function printpdf() {

		$this->load->model('tracking/apostoles');
		$this->load->model('tracking/trackingsa');
		$this->load->library('tracking');
		
		$track_id_group = isset($this->request->get['track_id_group']) ? (int)$this->request->get['track_id_group']: 0;
		if (isset($this->request->get['pdf']) && $this->request->get['pdf'])
		{
			$filter_data = [
				'filter_track_group_id' => $track_id_group,
				'filter_track_group_status_id' => 0,
				'filter_track_status_id' => array(10,20,34),
				'start'                 => null,
				'limit'                 => null
			];
		}else{
			$filter_data = [
				'filter_track_group_id' => $track_id_group,
				'filter_track_group_status_id' => array(10),
				'filter_track_status_id' => 10,
				'start'                 => null,
				'limit'                 => null
			];
		}
		$rows = $this->model_tracking_trackingsa->getTrackingDetails($filter_data);
		
		if($this->customer->getGroupId() == 6 ){
			$data['is_admin'] = 1;
		}else{
			$data['is_admin'] = 0;
		}
		
		
		#ean den einai gl_courier ή GL_Metaforiki kanei maziki
		if (!empty($rows) )
		{
			//var_dump('mesa',$rows[0]['metaforeas_id']);exit;
			if ( ($rows[0]['metaforeas_id'] <> '2' && $rows[0]['metaforeas_id'] <> '4') )
			{
				#μαζικά
				//var_dump('oristikopoisi');exit;
				#Case Geniki to ena na exei voucher
				
				if ( ($rows[0]['metaforeas_id']== '3' || $rows[0]['metaforeas_id'] == '5') && !isset($this->request->get['pdf']))
				{
					foreach ($rows as $row) 
					{
						//var_dump($row);exit;
						if ((empty($row['voucher_courier_code']) && empty($row['new_courier_voucher'])) )
						{
							//var_dump('edw',$row['voucher_courier']);exit;
							$merge_result = $this->db->query("SELECT distinct concat ( voucher_courier,'.',".$row['track_id'].") as new_voucher_courier FROM `oc_track_details` where track_id_group=".$track_id_group." and voucher_courier<>''")->row;
							if (isset($merge_result['new_voucher_courier']) && !empty($merge_result['new_voucher_courier']))
							{
								$new_voucher_courier = $merge_result['new_voucher_courier'];
							}else{
								$new_voucher_courier = '';
							}

							if (!empty($new_voucher_courier) ) {
								$this->db->query("
									UPDATE oc_track_details
										SET voucher_courier = '" .$new_voucher_courier . "'
										WHERE track_id = " . (int)$row['track_id'] . " AND voucher_courier = ''");
							}
							
						}
						$detail_trans_id = $this->tracking->insertDetailHistory($row['track_id'], $track_id_group, 20);
						$this->tracking->insertMasterHistory($track_id_group, 20, $detail_trans_id);
					}
				}else{
					if (!isset($this->request->get['pdf']))
					{
						$this->tracking->oristikopoisi_kai_apostoli_Voucher($track_id_group);
					}
				}
			}else{
				#αναλυτικα
				#elegxoume mia mia an exei keno gia na kanoume post stin GL
				/*23163492,23162894,23164598,23162864,23164879,23162903,23164673,23165621,23162952,23165450,23165075,23162914,23165378,23164704,23164599,23165151,23164718,23167088,23162949,23167211,23164572,23164651,23164805*/
				$check_pollapla_packlist = array();
				
				foreach ($rows as $row)
				{
					if ($row['packlist_of_pl1'])
					{
						$check_pollapla_packlist[] = array(
														'barcode_scan'		=>	$row['barcode_scan'],
														'metaforeas_id'		=>	$row['metaforeas_id'],
														'packlist_of_pl1'	=>	$row['packlist_of_pl1']
													);
					}
				}

				//var_dump('edw check_pollapla_packlist',$check_pollapla_packlist);exit;
				//var_dump($rows[0]['packlist_of_pl1']);
				//var_dump($rows[23]['packlist_of_pl1']);exit;
				if ( !empty($check_pollapla_packlist ) && !isset($this->request->get['pdf']))
				{
					#μαζικά
					//var_dump($rows[0]['packlist_of_pl1']);exit;
					//var_dump('oristikopoisi');exit;
					//$this->tracking->oristikopoisi_kai_apostoli_Voucher($track_id_group);
					foreach ($check_pollapla_packlist as $pollapla_packlist) 
					{
						$new_voucher_courier = '';
						if (!empty($pollapla_packlist['packlist_of_pl1']))
						{
							//$new_voucher_courier = random_int(100, 99999);
							$new_voucher_courier = $this->postGLVoucher($pollapla_packlist['barcode_scan'],$pollapla_packlist['metaforeas_id'],$pollapla_packlist['packlist_of_pl1']);
						
							//var_dump('start');exit;
							foreach ($rows as $row) 
							{
								//var_dump('edw',$row['voucher_courier']);exit;
								
								if (!empty($row['packlist_of_pl1']) && $pollapla_packlist['barcode_scan'] == $row['topshop_doctrn_id'] && $new_voucher_courier)
								{
									if (!empty($new_voucher_courier)) {
															
										$this->db->query("
												UPDATE oc_track_details
													SET voucher_courier = '" .$row['barcode_scan'] . "',
													voucher_zakcret = '" .$new_voucher_courier . "' 
													WHERE topshop_doctrn_id = " . (int)$row['topshop_doctrn_id'] . "
											");

									}
									
								}
								$detail_trans_id = $this->tracking->insertDetailHistory($row['track_id'], $track_id_group, 34);
								$this->tracking->insertMasterHistory($track_id_group, 20, $detail_trans_id);
							}
						}
					}
				}else{
					#kanonika oxi PL1
					if (!isset($this->request->get['pdf']))
					{
						foreach ($rows as $row) 
						{
							if ((empty($row['voucher_courier_code']) && empty($row['new_courier_voucher'])) )
							{
								//var_dump('edw',$row['voucher_courier']);exit;
								//$new_voucher_courier = random_int(100, 99999);
								
								$new_voucher_courier = $this->postGLVoucher($row['barcode_scan'],$row['metaforeas_id']);
								
								if (!empty($new_voucher_courier)) {
									
									/*$this->db->query("UPDATE oc_track_topshop_apostoles SET `voucher_courier` = '" . $new_voucher_courier . "', `voucher_courier_code` = 12, `voucher_courier_name` = 'GL_Metaforiki', `date_added` = NOW() WHERE `doctrn_id` = ".$row['barcode_scan']);	*/						
									$this->db->query("
										UPDATE oc_track_details
											SET voucher_courier = '" .$row['barcode_scan'] . "',
											voucher_zakcret = '" .$new_voucher_courier . "'
											WHERE track_id = " . (int)$row['track_id'] . "
									");

								
									$detail_trans_id = $this->tracking->insertDetailHistory($row['track_id'], $track_id_group, 34);
									$this->tracking->insertMasterHistory($track_id_group, 20, $detail_trans_id);
								}
							}else{
						
								$this->tracking->insertDetailHistory($row['track_id'], $track_id_group, 20);
								$this->tracking->insertMasterHistory($track_id_group, 20, $row['detail_trans_id']);
							}
						}
					}
				}

			}
				
			if (isset($rows[0]))
			{
		
				//master
				$first = $rows[0];

				$master = [
					'date_added'            => $first['date_added'] ?? '',
					'track_id_group'        => $first['track_id_group'] ?? $track_id_group,
					'track_group_status_id' => $first['track_group_status_id'] ?? '',
					'customer_id_added'     => $first['customer_id_added'] ?? '',
					'customer_id_modified'  => $first['customer_id_modified'] ?? '',
					'customer_id_from'      => $first['customer_id_from'] ?? '',
					'customer_from'         => $first['customer_from'] ?? '',
					'ypeuthinos_name'       => $first['ypeuthinos_name'] ?? '',
					'digital_signature'     => $first['digital_signature'] ?? '',
					'metaforeas_id'         => $first['metaforeas_id'] ?? '',
					'metaforeas_name'       => $first['metaforeas_name'] ?? '',
					'metaforeas_voucher'    => $first['metaforeas_voucher'] ?? '',
					'sxolia'                => $first['sxolia'] ?? '',
					'packlist_of_pl1'       => $first['packlist_of_pl1'] ?? '',
					'mega_hub_id_to'       	=> $first['mega_hub_id_to'] ?? '',
					'mega_customer_hub_to'  => $first['mega_customer_hub_to'] ?? '',
					'mega_hub_id_name_selected'  => $first['mega_hub_id_name_selected'] ?? '',
					'mega_voucher'       	=> $first['mega_voucher'] ?? '',
					'mega_voucher_sxolia'   => $first['mega_voucher_sxolia'] ?? '',
					'hide_voucher'          => (($first['metaforeas_id']==2 || $first['metaforeas_id']==3 || $first['metaforeas_id']==4 || $first['metaforeas_id']==5) ? 1 : 0),
				];
				//var_dump($master);exit;
				// details
				$details = [];
				//var_dump($rows);exit;
				foreach ($rows as $row) {
					$details[] = [
						'track_id'         	=> $row['track_id'],
						'track_status_id'  	=> $row['track_status_id'],
						'voucher_courier' 	=> (!empty($row['new_courier_voucher']) ? $row['new_courier_voucher'] : $row['voucher_courier']),
						'topshop_doctrn_id'	=> $row['topshop_doctrn_id'],
						'barcode_scan'		=> $row['barcode_scan'],
						'aberon_wms_id'		=> $row['aberon_wms_id'],
						'customer_id_to'   	=> $row['customer_id_to'],
						'customer_to'      	=> $row['customer_to'],
						'topshop_pl1'      	=> $row['topshop_pl1'],
					];
				}
	
				$data['tracking_info'] = [
					'master'  => $master,
					'details' => $details,
				];
				
				//var_dump('dddd',$data['tracking_info']);
				$html = $this->load->view('tracking/trackingsa_pdf', $data);
				//echo $html;exit;
				//dompdf
				$dompdf = new \Dompdf\Dompdf();
				$dompdf->loadHtml($html, 'UTF-8');
				$dompdf->setPaper('A4', 'portait');
				$dompdf->render();

				$pdfName = 'apostoli-' . date('Ymd-His') . '.pdf';
				$dompdf->stream($pdfName, ['Attachment' => false]);
				
				exit;
			}else{
				echo '1.Το Δελτίο έχει οριστικοποιηθεί.';
				echo 'No PDF';exit;
			}
		}else{
			//echo '2.Το Δελτίο έχει οριστικοποιηθεί.';exit;
			$track_id_group = isset($this->request->get['track_id_group']) ? (int)$this->request->get['track_id_group'] : 0;
			if ($track_id_group)
			{
				$this->response->redirect($this->url->link('tracking/trackingsa/printpdf','track_id_group='.$track_id_group.'&pdf=1',true));
			}
		}
	}

	public function printrackpdf() {
		$this->load->model('tracking/apostoles');
		$this->load->model('tracking/trackingsa');
		$this->load->library('tracking');

		$track_id       = isset($this->request->get['track_id']) ? (int)$this->request->get['track_id'] : 0;
		$track_id_group = isset($this->request->get['track_id_group']) ? (int)$this->request->get['track_id_group'] : 0;

		$filter_data = [
			'filter_track_id' => $track_id,
			'start'           => 0,
			'limit'           => 500
		];

		$rows = $this->model_tracking_trackingsa->getTrackingDetails($filter_data);
		//var_dump($rows);exit;
		if (empty($rows) || !is_array($rows)) {
			// handle no data gracefully
			$this->response->setOutput('No data found');
			return;
		}

		$firstRow = $rows[0];

		$use_packlist = (!empty($firstRow['packlist_of_pl1']) &&!empty($firstRow['barcode_scan']) &&$firstRow['packlist_of_pl1'] == $firstRow['barcode_scan']);
		
		
		if ($use_packlist) {
			$rows_packlist = $this->model_tracking_trackingsa->getTrackingDetailsPacklist($filter_data);

			if (!empty($rows_packlist) && is_array($rows_packlist)) {
				$rows = $rows_packlist;
				$firstRow = $rows[0];
			}
		}

		$master = [
			'date_added'            => $firstRow['date_added'] ?? '',
			'track_id_group'        => $firstRow['track_id_group'] ?? $track_id_group,
			'track_group_status_id' => $firstRow['track_group_status_id'] ?? '',
			'customer_id_added'     => $firstRow['customer_id_added'] ?? '',
			'customer_id_modified'  => $firstRow['customer_id_modified'] ?? '',
			'customer_id_from'      => $firstRow['customer_id_from'] ?? '',
			'customer_from'         => $firstRow['customer_from'] ?? '',
			'ypeuthinos_name'       => $firstRow['ypeuthinos_name'] ?? '',
			'digital_signature'     => $firstRow['digital_signature'] ?? '',
			'metaforeas_id'         => $firstRow['metaforeas_id'] ?? '',
			'metaforeas_name'       => $firstRow['metaforeas_name'] ?? '',
			'metaforeas_voucher'    => $firstRow['metaforeas_voucher'] ?? '',
			'sxolia'                => $firstRow['sxolia'] ?? '',
		];

		$details = array();
		foreach ($rows as $row) {
			$details[] = [
				'customer_from'            => $row['customer_from'] ?? '',
				'customer_to'              => $row['customer_to'] ?? '',
				'track_status_name'        => $row['track_status_name'] ?? '',
				'track_group_status_name'  => $row['track_group_status_name'] ?? '',
				'track_id_group'           => $row['track_id_group'] ?? '',
				'track_id'                 => $row['track_id'] ?? '',
				'track_group_status_id'    => $row['track_group_status_id'] ?? '',
				'customer_id_from'         => $row['customer_id_from'] ?? '',
				'metaforeas_id'            => $row['metaforeas_id'] ?? '',
				'sxolia'                   => $row['sxolia'] ?? '',
				'ypeuthinos_name'          => $row['ypeuthinos_name'] ?? '',
				'digital_signature'        => $row['digital_signature'] ?? '',
				'barcode_scan'             => $row['barcode_scan'] ?? '',
				'packlist_of_pl1'          => $row['packlist_of_pl1'] ?? '',   
				'date_added'               => $row['date_added'] ?? '',
				'date_modified'            => $row['date_modified'] ?? '',
			];
		}

		$data = [
			'details' => $details,
			'master'  => $master
		];

		$html = $this->load->view('tracking/trackingsa_track_pdf', $data);
		$dompdf = new \Dompdf\Dompdf();
		$dompdf->loadHtml($html, 'UTF-8');
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();
		$pdfName = 'apostoli-' . date('Ymd-His') . '.pdf';
		$dompdf->stream($pdfName, ['Attachment' => false]);
		exit;
	}
	
	
	public function postGLVoucherManual() 
	{
		//https://tracking.zakcret.gr/index.php?route=tracking/trackingsa/postGLVoucherManual&barcode_scan=41056197,41056693&metaforeas_id=4
		//http://localhost/tracking.gr/index.php?route=tracking/trackingsa/postGLVoucherManual&barcode_scan=TR-53248&metaforeas_id=4
		/*$barcode_scan_array= array(41057028,41057029,41057030,41057031,41057032,41057033,41057034,41057037,41057039,41057057,41057070,41057091,41057093,41057102,41057119,41057121,41057124,41057126,41057127,41057150,41057162,41057189,41057224,41057271,41057274,41057349,41057368,41057401,41057528,41057664,41057740,41057807,41057911,41058076,41058112);*/
		//$barcode_scan_array= array(41056781);
		//$metaforeas_id = 4;		//https://tracking.zakcret.gr/index.php?route=tracking/trackingsa/postGLVoucherManual&barcode_scan=22222&metaforeas_id=2
		//$barcode_scan = $this->request->get['barcode_scan'];
		//$metaforeas_id = $this->request->get['metaforeas_id'];
		$barcode_scan_array = array();
		if (1==1)
		{
		
		//$barcode_scan_array=array(23157530);
		//$metaforeas_id = 4;		//23157530,23157119,23156839,23157094,23157095,23157545,23157868,23157098,23157548,23157549,23159154,23157353,23157867,23157558,23157130,23157490,23157509,23157112,23157029,23157564,23159123,23157090,23157108,23157869,23157133
			#2356786,2157265,3157535 no voucher cretaed
			//lathos store id
			/* $barcode_scan_array=array(
23157558,2356786,23157130,23157490,23157509,23157112,23157029,23157564,23159123,23157090,23157108,23157869,23157498,23157120,23157173,2157265,3157535,23157133,);*/
			//$metaforeas_id = 4;
			//$barcode_scan_array = array();
			if (empty($barcode_scan_array) && isset($this->request->get['barcode_scan']) && isset($this->request->get['metaforeas_id']))
			{
				$barcode_scan_array= explode(",", $this->request->get['barcode_scan'] );
				$metaforeas_id = $this->request->get['metaforeas_id'];
			}
		}
		
		//$metaforeas_id = 2; //metaforiki courier
		//$metaforeas_id = 4; //metaforiki GL fortiga
		//var_dump($barcode_scan_array,$metaforeas_id);exit;
		if (!empty($barcode_scan_array) && !empty($metaforeas_id))
		{
			foreach ($barcode_scan_array as $barcode_scan)
			{
				//var_dump($barcode_scan);exit;
				$barcode_scan = $barcode_scan;
				
				//var_dump($barcode_scan,$metaforeas_id);exit;
				$url = "http://mobile.megafrost.gr/api/CustomerDetails/InsertPartnerCourierTransaction";
				
				if($metaforeas_id == 2){
					$custom_headers = array(
						  'Content-Type: application/json'
						, 'APIkey: 1ZFVeu04nsORtc5kD2u8Gkk4rWRNsE1NVY2'
						, 'PartnerCode: ZAK'
						, 'PartnerSubscriptionKey: NMpnJVceMNtkPrE7nEjcCNO8wfaHH4Iq6Ci'
					);
				}elseif ($metaforeas_id == 4) {
					$custom_headers = array(
						  'Content-Type: application/json'
						, 'APIkey: ZTwsaKNdpnAznhqpu0kUohaN6SMCJZWT9ET'
						, 'PartnerCode: ZKC'
						, 'PartnerSubscriptionKey: ZAkreqRepnJVceThR3nXtyWKgEymFGd7OFa'
					);
				}
				//var_dump($custom_headers);exit;
				$voucher_courier = 'GL-no voucher created';
			
		if (strpos($barcode_scan, 'TR-') !== false || strpos($barcode_scan, 'HB-') !== false )
		{
	
			$track_id_group = str_replace('TR-','',$barcode_scan);
			$sql = "
					SELECT
						t.metaforeas_id,
								(select group_concat(barcode_scan) as packlist_of_pl1 FROM `oc_track_details` WHERE track_id_group=$track_id_group) as tr_pollapla,
								td.barcode_scan,
									td.track_id,
									td.track_id_group,
									td.date_added,
									c1.firstname,
									c1.lastname,
									c2.firstname as firstname_to,
									c2.lastname as lastname_to,
									td.customer_id_to AS lathos_branch_detail,
									c2.topshop_store_id AS customer_topshop_store_id,
									c1.gl_code AS swsto_gl_code_id,
									
									a.branch_id_to AS swsto_branch_id_to,
									a.branch_id_to_descr AS swsto_branch_id_to_descr,
								
									t.customer_id_from,
									
									CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
									CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
									(SELECT gl_code	FROM oc_customer WHERE customer_id = c2.customer_id ) as swsto_gl_code_id_to,
									c2.telephone as telephone,
									c2.email as email,
									ad.address_1,
									ad.city,
									td.customer_id_to,
									ad.country_id,
									z.name as state,
									ad.postcode as postcode
									
								FROM
									`oc_track_master` t
									LEFT JOIN oc_customer c1 ON c1.customer_id = t.customer_id_from
									LEFT JOIN oc_track_details td ON td.track_id_group = t.track_id_group
									LEFT JOIN oc_customer c2 ON c2.customer_id = t.mega_hub_id_to
									LEFT JOIN oc_track_topshop_apostoles a ON a.doctrn_id = td.barcode_scan 
									LEFT JOIN oc_address ad ON ad.address_id = c2.address_id 
									LEFT JOIN oc_zone z ON z.zone_id=ad.zone_id

								WHERE
								 td.voucher_courier ='" . $this->db->escape($barcode_scan) . "'
								 AND td.track_id_group ='" . $this->db->escape($track_id_group) . "'
								
									 
								 GROUP BY td.barcode_scan
								ORDER BY
									td.track_id ";
			if (strpos($barcode_scan, 'HB-') !== false ) // otan einai apo to HUB tote na psaxnei to HUB-track_id_group
			{
			
				$explode = explode('.',$barcode_scan);
				if (isset($explode[0]) && strpos($barcode_scan, 'HB-') !== false )
				{
					$track_id_group = str_replace('HB-','',$barcode_scan);	
					$sql = "
							SELECT
								t.metaforeas_id,
										(select group_concat(barcode_scan) as packlist_of_pl1 FROM `oc_track_details` WHERE track_id_group=$track_id_group) as tr_pollapla,
										td.barcode_scan,
											td.track_id,
											td.track_id_group,
											td.date_added,
											c1.firstname,
											c1.lastname,
											c2.firstname as firstname_to,
											c2.lastname as lastname_to,
											td.customer_id_to AS lathos_branch_detail,
											c2.topshop_store_id AS customer_topshop_store_id,
											c1.gl_code AS swsto_gl_code_id,
											
											a.branch_id_to AS swsto_branch_id_to,
											a.branch_id_to_descr AS swsto_branch_id_to_descr,
										
											t.customer_id_from,
											
											CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
											CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
											(SELECT gl_code	FROM oc_customer WHERE customer_id = c2.customer_id ) as swsto_gl_code_id_to,
											c2.telephone as telephone,
											c2.email as email,
											ad.address_1,
											ad.city,
											td.customer_id_to,
											ad.country_id,
											z.name as state,
											ad.postcode as postcode
											
										FROM
											`oc_track_master` t
											LEFT JOIN oc_customer c1 ON c1.customer_id = t.customer_id_from
											LEFT JOIN oc_track_details td ON td.track_id_group = t.track_id_group
											LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to
											LEFT JOIN oc_track_topshop_apostoles a ON a.doctrn_id = td.barcode_scan 
											LEFT JOIN oc_address ad ON ad.address_id = c2.address_id 
											LEFT JOIN oc_zone z ON z.zone_id=ad.zone_id

										WHERE
										 td.voucher_courier ='" . $this->db->escape($barcode_scan) . "'
										 AND td.track_id_group ='" . $this->db->escape($track_id_group) . "'
										
											 
										 GROUP BY td.barcode_scan
										ORDER BY
											td.track_id ";
				}
				
			}
			
		}else{
		
			$sql = "
			SELECT
				t.metaforeas_id,
				
						td.barcode_scan,
							td.track_id,
							td.track_id_group,
							td.date_added,
							c1.firstname,
							c1.lastname,
							c2.firstname as firstname_to,
							c2.lastname as lastname_to,
							td.customer_id_to AS lathos_branch_detail,
							c2.topshop_store_id AS customer_topshop_store_id,
							c1.gl_code AS swsto_gl_code_id,
							
							a.branch_id_to AS swsto_branch_id_to,
							a.branch_id_to_descr AS swsto_branch_id_to_descr,
						
							t.customer_id_from,
							
							CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
							CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
							(SELECT gl_code	FROM oc_customer WHERE customer_id = c2.customer_id and topshop_store_id = a.branch_id_to) as swsto_gl_code_id_to,
							c2.telephone as telephone,
							c2.email as email,
							ad.address_1,
							ad.city,
							td.customer_id_to,
							ad.country_id,
							z.name as state,
							ad.postcode as postcode
							
						FROM
							`oc_track_master` t
							LEFT JOIN oc_customer c1 ON c1.customer_id = t.customer_id_from
							LEFT JOIN oc_track_details td ON td.track_id_group = t.track_id_group
							LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to
							LEFT JOIN oc_track_topshop_apostoles a ON a.doctrn_id = td.barcode_scan 
							LEFT JOIN oc_address ad ON ad.address_id = c2.address_id 
							LEFT JOIN oc_zone z ON z.zone_id=ad.zone_id

						WHERE
						 td.barcode_scan ='" . $this->db->escape($barcode_scan) . "'
						 #panta to teleutaio
						 AND t.track_id_group = (select max(track_id_group) from oc_track_details where barcode_scan ='" . $this->db->escape($barcode_scan) . "')
							 
						 GROUP BY td.barcode_scan
						ORDER BY
							td.track_id ";
				}
		
						
				//echo $sql;exit;
				$customer_data= $this->db->query($sql)->row;
				//var_dump($customer_data);exit;
				if ($customer_data)
				{
					
					if (isset($customer_data['tr_pollapla']) && !empty($customer_data['tr_pollapla']))
					{
						$packlist_of_pl1 = $customer_data['tr_pollapla'];
					}
			
					$companyLocationCode = 'GL001';
					$PartnerLocationCode = 'ZAC001';
					
					if ($customer_data['metaforeas_id'] == 4) {
						$companyLocationCode = 'GLZ';
					}
					
				
					if (empty($customer_data['track_id_group']) && empty($customer_data['customer_to_name']))
					{
						var_dump('LATHOS STOIXEIA');exit;
					}
					if (!empty($customer_data['swsto_gl_code_id']))
					{
						$PartnerLocationCode = $customer_data['swsto_gl_code_id'];
					}else{
						
						var_dump('1.LATHOS STORE_ID');exit;
					}
					
					if ($barcode_scan=='41056781')
					{
						var_dump('companyLocationCode',$companyLocationCode);
						var_dump('PartnerLocationCode',$PartnerLocationCode);
					}
					$intenal_barcode = $barcode_scan;
					#malakia oikonomakis o korydallos otan estelne se eshop eskage Invlid partner Location
					if ($companyLocationCode=='GLZ' && $PartnerLocationCode=='104' && $customer_data['email']=='apothikieshop@zakcret.gr')
					{
						$intenal_barcode = 'internal-barcode1024145';
					}
					
					$customer_to_id = $customer_data['customer_id_to'];
			
					$swsto_gl_code_id_to = $customer_data['swsto_gl_code_id_to'];
					$data = array(
						'Barcode' 				=> $barcode_scan ,
						'DocumentDate' 			=> date("d-m-Y"),
						'TransactionStatusCode' => 1000,
						'CompanyLocationCode' 	=> $companyLocationCode,
						'DocumentNo' 			=> $customer_data['track_id_group'],
						'DocumentDescription' 	=> 'Τιμολόγιο Πώλησης - Δελτίο αποστολής',
						'TotalPackages' 		=> 1,
						'TotalCollectionValue' 	=> 0,
						'TotalTransactionCost' 	=> 0,
						'DocumentValue1' 		=> 0,
						'DocumentValue3' 		=> 0,
						'DocumentValue2' 		=> 0,
						'DocumentValue4' 		=> 0,
						'DocumentValue5' 		=> 0,
						'PartnerLocationCode' 	=> $PartnerLocationCode, #απο που φεύγει
						'PickupDatefrom' 		=> date("d-m-Y"),
						'PickupDateto' 			=> date("d-m-Y"),
						'PickupTimefrom' 		=> "01-01-1900 07:00:00",
						'PickupTimeto' 			=> "01-01-1900 23:00:00",
						'DeliveryDatefrom' 		=> date("d-m-Y"),
						'DeliveryDateto' 		=> date("d-m-Y"),
						'DeliveryTimefrom' 		=> "01-01-1900 08:00:00",
						'DeliveryTimeTo' 		=> "01-01-1900 19:00:00",
						'DeliveryInstructions' 	=> (!empty($packlist_of_pl1) ?  substr($packlist_of_pl1, 0, 199) : 'NA'),
						'DeliveryComments' 		=> 'Παραλαβή automated by tracking.zakcret.gr',
						'CustomerCode' 			=> $customer_data['customer_to_name'],
						'CustomerName' 			=> $customer_data['customer_to_name']. ' ('.$swsto_gl_code_id_to.')',
						'CustomerAddress' 		=> $customer_data['address_1'] ,
						'CustomerAddressNumber' => "0",
						'CustomerCity' 			=> $customer_data['city'],
						'CustomerState' 		=> $customer_data['state'],
						'CustomerCountry' 		=> "ΕΛΛΑΔΑ",
						'CustomerPost' 			=> $customer_data['postcode'],
						'CustomerMobile' 		=> $customer_data['telephone'],
						'CustomerPhone' 		=> $customer_data['telephone'],
						'CustomerFloor' 		=> 0,
						'CustomerGender'		=> null,
						'CustomerEmail' 		=> $customer_data['email'],
						'RouteGroup' 			=> null,
						'RouteGroupOrder' 		=> null,
						'IsFlexibleCollection' => "true",
						'Detail' => array
									(
										array(
											'Barcode' 	=> $barcode_scan,
											'Packages' 	=> 1,
											'TransactionCost' => 0, 
											'Length' 	=> 0,
											'Height' 	=> 0,
											'Width' 	=> 0,
											'DocumentValue1' => 0,
											'DocumentValue2' => 0,
											'DocumentValue3' => 0,
											'DocumentValue4' => 0,
											'DocumentValue5' => 0,
											'TransactionStatusCode' => 1000,
											'CompanyLocationCode' 	=> $companyLocationCode,
										)
									)
									
					);
	
					if ($customer_data['metaforeas_id'] == 4) {
						if (isset($packlist_of_pl1) && !empty($packlist_of_pl1))
						{
							$explode_paks = explode(',',$packlist_of_pl1);
							foreach ($explode_paks as $pak)
							{
								$data['Detail'][] = [
									'Barcode'               => $pak,
									'Packages'              => 1,
									'TransactionCost'       => 0,
									'Length'                => 0,
									'Height'                => 0,
									'Width'                 => 0,
									'DocumentValue1'        => 0,
									'DocumentValue2'        => 0,
									'DocumentValue3'        => 0,
									'DocumentValue4'        => 0,
									'DocumentValue5'        => 0,
									'TransactionStatusCode' => 1000,
									'CompanyLocationCode'   => $companyLocationCode, 
									'materialcode'          => 'internal-Customer',
									'materialdescription'   => 'Internal Address',
								];
							}
						}else{
							$data['Detail'][] = [
								'Barcode'               => $intenal_barcode,
								'Packages'              => 1,
								'TransactionCost'       => 0,
								'Length'                => 0,
								'Height'                => 0,
								'Width'                 => 0,
								'DocumentValue1'        => 0,
								'DocumentValue2'        => 0,
								'DocumentValue3'        => 0,
								'DocumentValue4'        => 0,
								'DocumentValue5'        => 0,
								'TransactionStatusCode' => 1000,
								'CompanyLocationCode'   => $companyLocationCode, 
								'materialcode'          => 'internal-Customer',
								'materialdescription'   => 'Internal Address',
							];
						}
					}
					
					if ($barcode_scan=='420245335')
					{
						var_dump($data);
					}
					//var_dump($data);exit;
					$response = $this->tracking->callApi($url,'POST',$data,$custom_headers);
				
					if ($response['data']['statusCode']==400)
					{
						//echo $response["data"]['message'];exit;
						$voucher_courier = $response["data"]['message'];
						echo 'companyLocationCode:'.$companyLocationCode.' - PartnerLocationCode:'.$PartnerLocationCode.' | ';
					}else{
						$voucher_courier = $response['data']['result']['masterVoucher'];
						
						
						
					}
				}	
				if (!empty($voucher_courier) && !empty($packlist_of_pl1)) {
									
					if ( (strpos($barcode_scan, 'TR-') !== false) || (strpos($barcode_scan, 'HB-') !== false) )
					{
						$explode_paks = explode(',',$packlist_of_pl1);
						//var_dump($explode_paks);exit;
						foreach ($explode_paks as $pak)
						{								
							$this->db->query("
											UPDATE oc_track_details
												SET 
												voucher_zakcret = '" .$voucher_courier . "' 
												WHERE topshop_doctrn_id = " . (int)$pak . "
										");
										
						}
					}

				}
				echo $barcode_scan.':'.$voucher_courier.'</br>';
				sleep(1);
			}
		}else{
			echo 'no records';exit;
		}

	}
	
	public function repostGLVoucher() 
	{
		$barcode_scan = $this->request->get['barcode_scan'];
		$metaforeas_id = $this->request->get['metaforeas_id'];
		$track_id_group = $this->request->get['track_id_group'];
		$track_id = $this->request->get['track_id'];
		$packlist_of_pl1 = (isset($this->request->get['packlist_of_pl1']) ? $this->request->get['packlist_of_pl1'] : null);
		$topshop_doctrn_id = (isset($this->request->get['topshop_doctrn_id']) ? $this->request->get['topshop_doctrn_id'] : null);
		//var_dump($barcode_scan,$metaforeas_id,$packlist_of_pl1);exit;
		$new_voucher_courier = $this->postGLVoucher($barcode_scan,$metaforeas_id,$packlist_of_pl1) ;
		//echo $new_voucher_courier;exit;
		if (!empty($new_voucher_courier) && empty($packlist_of_pl1)) {
									
			/*$this->db->query("UPDATE oc_track_topshop_apostoles SET `voucher_courier` = '" . $new_voucher_courier . "', `voucher_courier_code` = 12, `voucher_courier_name` = 'GL_Metaforiki', `date_added` = NOW() WHERE `doctrn_id` = ".$row['barcode_scan']);	*/						
			$this->db->query("
				UPDATE oc_track_details
					SET voucher_courier = '" .$barcode_scan . "',
					voucher_zakcret = '" .$new_voucher_courier . "' 
					WHERE track_id = " . (int)$track_id . "
			");

		}
		if (!empty($new_voucher_courier) && !empty($packlist_of_pl1)) {
									
			/*$this->db->query("UPDATE oc_track_topshop_apostoles SET `voucher_courier` = '" . $new_voucher_courier . "', `voucher_courier_code` = 12, `voucher_courier_name` = 'GL_Metaforiki', `date_added` = NOW() WHERE `doctrn_id` = ".$row['barcode_scan']);	*/						
			$this->db->query("
										UPDATE oc_track_details
											SET voucher_courier = '" .$barcode_scan . "',
											voucher_zakcret = '" .$new_voucher_courier . "' 
											WHERE topshop_doctrn_id = " . (int)$topshop_doctrn_id . "
											AND track_id_group = '" . (int)$track_id_group . "'
									");

		}
		//exit;
		$this->response->redirect($this->url->link('tracking/trackingsa/deltio','track_id_group='.$track_id_group.'&pdf=1',true)); 
		
		
	}
	public function postGLVoucher($barcode_scan,$metaforeas_id,$packlist_of_pl1='') 
	{
		
		
		$debug = true;
		
		if ($debug == true)
		{
			$log = new \Log('postGLvoucher.log');

			$log->write('barcode_scan:'.$barcode_scan);
			$log->write('metaforeas_id:'.$metaforeas_id);
			$log->write('packlist_of_pl1:'.$packlist_of_pl1);
			
		}
		
			
		$url = "http://mobile.megafrost.gr/api/CustomerDetails/InsertPartnerCourierTransaction";
		if ($barcode_scan=='41056781')
		{
			//$metaforeas_id = 2;
		}
		if($metaforeas_id == 2){
			$custom_headers = array(
				  'Content-Type: application/json'
				, 'APIkey: 1ZFVeu04nsORtc5kD2u8Gkk4rWRNsE1NVY2'
				, 'PartnerCode: ZAK'
				, 'PartnerSubscriptionKey: NMpnJVceMNtkPrE7nEjcCNO8wfaHH4Iq6Ci'
			);
		}elseif ($metaforeas_id == 4) {
			$custom_headers = array(
				  'Content-Type: application/json'
				, 'APIkey: ZTwsaKNdpnAznhqpu0kUohaN6SMCJZWT9ET'
				, 'PartnerCode: ZKC'
				, 'PartnerSubscriptionKey: ZAkreqRepnJVceThR3nXtyWKgEymFGd7OFa'
			);
		}
	
		$voucher_courier = 'GL-no voucher created';
		//var_dump($barcode_scan);exit;
		if (strpos($barcode_scan, 'TR-') !== false )
		{
			if ($debug == true)
			{
				$log->write('mesa TR-:'.$barcode_scan);
			}
			if (strpos($barcode_scan, 'HB-') !== false ) // otan einai apo to HUB tote na psaxnei to HUB-track_id_group Ή από SUPERHB
			{
				if ($debug == true)
				{
					$log->write('mesa HB-:'.$barcode_scan);
					
				}
				$explode = explode('.',$barcode_scan);
				if (isset($explode[0]) && (strpos($barcode_scan, 'HB-') !== false  ))
				{
					
					if(strpos($barcode_scan, 'HB-') !== false){
						$track_id_group = str_replace('HB-','',$explode[0]);	
					}
					
					//54325.TR-54237
					$sql_tr = "
							SELECT
								t.metaforeas_id,
										(select group_concat(barcode_scan) as packlist_of_pl1 FROM `oc_track_details` WHERE track_id_group='".$track_id_group."') as tr_pollapla,
										td.barcode_scan,
											td.track_id,
											td.track_id_group,
											td.date_added,
											c1.firstname,
											c1.lastname,
											c2.firstname as firstname_to,
											c2.lastname as lastname_to,
											td.customer_id_to AS lathos_branch_detail,
											c2.topshop_store_id AS customer_topshop_store_id,
											c1.gl_code AS swsto_gl_code_id,
											
											a.branch_id_to AS swsto_branch_id_to,
											a.branch_id_to_descr AS swsto_branch_id_to_descr,
										
											t.customer_id_from,
											
											CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
											CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
											(SELECT gl_code	FROM oc_customer WHERE customer_id = c2.customer_id ) as swsto_gl_code_id_to,
											c2.telephone as telephone,
											c2.email as email,
											ad.address_1,
											ad.city,
											td.customer_id_to,
											ad.country_id,
											z.name as state,
											ad.postcode as postcode
											
										FROM
											`oc_track_master` t
											LEFT JOIN oc_customer c1 ON c1.customer_id = t.customer_id_from
											LEFT JOIN oc_track_details td ON td.track_id_group = t.track_id_group
											LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to
											LEFT JOIN oc_track_topshop_apostoles a ON a.doctrn_id = td.barcode_scan 
											LEFT JOIN oc_address ad ON ad.address_id = c2.address_id 
											LEFT JOIN oc_zone z ON z.zone_id=ad.zone_id

										WHERE
										 ( td.voucher_courier ='" . $this->db->escape($barcode_scan) . "' or td.voucher_courier ='')
										 AND td.track_id_group ='" . $this->db->escape($track_id_group) . "'
										
											 
										 GROUP BY td.barcode_scan
										ORDER BY
											td.track_id LIMIT 1";
											//var_dump($sql_tr);exit;
					if ($debug == true)
					{
						$log->write('2.MASTER VOUCHER SQL:'.$sql_tr);
					}
				
				}
			
			}else{
				
				$track_id_group = str_replace('TR-','',$barcode_scan);
				$sql_tr = "
					SELECT
						t.metaforeas_id,
								(select group_concat(barcode_scan) as packlist_of_pl1 FROM `oc_track_details` WHERE track_id_group=$track_id_group) as tr_pollapla,
								td.barcode_scan,
									td.track_id,
									td.track_id_group,
									td.date_added,
									c1.firstname,
									c1.lastname,
									c2.firstname as firstname_to,
									c2.lastname as lastname_to,
									td.customer_id_to AS lathos_branch_detail,
									c2.topshop_store_id AS customer_topshop_store_id,
									c1.gl_code AS swsto_gl_code_id,
									
									a.branch_id_to AS swsto_branch_id_to,
									a.branch_id_to_descr AS swsto_branch_id_to_descr,
								
									t.customer_id_from,
									
									CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
									CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
									(SELECT gl_code	FROM oc_customer WHERE customer_id = c2.customer_id ) as swsto_gl_code_id_to,
									c2.telephone as telephone,
									c2.email as email,
									ad.address_1,
									ad.city,
									td.customer_id_to,
									ad.country_id,
									z.name as state,
									ad.postcode as postcode
									
								FROM
									`oc_track_master` t
									LEFT JOIN oc_customer c1 ON c1.customer_id = t.customer_id_from
									LEFT JOIN oc_track_details td ON td.track_id_group = t.track_id_group
									LEFT JOIN oc_customer c2 ON c2.customer_id = t.mega_hub_id_to
									LEFT JOIN oc_track_topshop_apostoles a ON a.doctrn_id = td.barcode_scan 
									LEFT JOIN oc_address ad ON ad.address_id = c2.address_id 
									LEFT JOIN oc_zone z ON z.zone_id=ad.zone_id

								WHERE
								 ( td.voucher_courier ='" . $this->db->escape($barcode_scan) . "' or td.voucher_courier ='')
								 AND td.track_id_group ='" . $this->db->escape($track_id_group) . "'
								
									 
								 GROUP BY td.barcode_scan
								ORDER BY
									td.track_id LIMIT 1";
				if ($debug == true)
				{
					$log->write('1.MASTER VOUCHER SQL:'.$sql_tr);
				}
				
				
			}
			if ($debug == true)
			{
				$log->write('3.MASTER VOUCHER SQL:'.$sql_tr);
			}
			$customer_data= $this->db->query($sql_tr)->row;
		}else{
		//VAR_DUMP($barcode_scan,$this->request->get['track_id_group']);exit;
		//SUPERHB-58674,4,'HB-58642','600073897','0000074498','0000074495','0000074460','0000074428'
		//HB-58676" int(4) "0000074612,0000074664"
		//var_dump('edw3',$barcode_scan);exit;
			$hb_topshop_pl1 = '';
			if (strpos($barcode_scan, 'HB-') !== false || strpos($barcode_scan, 'SUPERHB-') !== false) // otan einai apo to SUPERHUB tote na psaxnei to HUB-track_id_group
			{
				//$track_id_group = str_replace('HB-','',$barcode_scan);
				$hb= $this->db->query("select voucher_courier,topshop_pl1  from oc_track_details where track_id_group = '".$this->request->get['track_id_group']."' limit 1")->row;
				
				//var_dump(isset($hb['voucher_courier']) && !empty($hb['voucher_courier']) && strpos($barcode_scan, 'SUPERHB-') !== false);exit;
				if(isset($hb['voucher_courier']) && !empty($hb['voucher_courier']) && strpos($barcode_scan, 'SUPERHB-') !== false)
				{
					if(strpos($barcode_scan, 'SUPERHB-') !== false){
						$hb_topshop_pl1 = $hb['topshop_pl1'];
						
					}else{
						//var_dump($barcode_scan);exit;
						$barcode_scan = $hb['voucher_courier']; //HB-58642
						$hb_topshop_pl1 = $hb['topshop_pl1']; //HB-58642
					}
					
					//var_dump($barcode_scan);exit;
					#eskage to post stin GL
					$hb_deltia= $this->db->query("select group_concat(barcode_scan) as hb_pollapla_deltia FROM `oc_track_details` WHERE track_id_group='".$this->request->get['track_id_group']."' and barcode_scan not like 'HB-%'")->row;
					
					if(isset($hb_deltia['hb_pollapla_deltia']) && !empty($hb_deltia['hb_pollapla_deltia']))
					{
						$packlist_of_pl1 = $hb_deltia['hb_pollapla_deltia'];
					}
					
					
				}else{
					#eskage to post stin GL
					$hb_deltia= $this->db->query("select group_concat(barcode_scan) as hb_pollapla_deltia FROM `oc_track_details` WHERE track_id_group='".$this->request->get['track_id_group']."'")->row;
					//var_dump($hb_deltia);exit;
					if(isset($hb_deltia['hb_pollapla_deltia']) && !empty($hb_deltia['hb_pollapla_deltia']))
					{
						$packlist_of_pl1 = $hb_deltia['hb_pollapla_deltia'];
					}
				}
				
			}
			//var_dump('edw',$barcode_scan,$metaforeas_id,$packlist_of_pl1);exit;
			$sql = "
			SELECT
				t.metaforeas_id,
				
						td.barcode_scan,
							td.track_id,
							td.track_id_group,
							td.date_added,
							c1.firstname,
							c1.lastname,
							c2.firstname as firstname_to,
							c2.lastname as lastname_to,
							td.customer_id_to AS lathos_branch_detail,
							c2.topshop_store_id AS customer_topshop_store_id,
							c1.gl_code AS swsto_gl_code_id,
							
							a.branch_id_to AS swsto_branch_id_to,
							a.branch_id_to_descr AS swsto_branch_id_to_descr,
							(SELECT gl_code	FROM oc_customer WHERE customer_id = c2.customer_id and topshop_store_id = a.branch_id_to) as swsto_gl_code_id_to,
							t.customer_id_from,
							
							CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
							CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
							c2.telephone as telephone,
							c2.email as email,
							ad.address_1,
							ad.city,
							
							ad.country_id,
							z.name as state,
							ad.postcode as postcode
							
						FROM
							`oc_track_master` t
							LEFT JOIN oc_customer c1 ON c1.customer_id = t.customer_id_from
							LEFT JOIN oc_track_details td ON td.track_id_group = t.track_id_group
							LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to";
					if(strpos($barcode_scan, 'SUPERHB-') !== false && isset($hb_topshop_pl1) && !empty($hb_topshop_pl1)){
						$sql.="	LEFT JOIN oc_track_topshop_apostoles a ON a.doctrn_id = $hb_topshop_pl1 ";
					}elseif(strpos($barcode_scan, 'HB-') !== false){	
						$sql.="	LEFT JOIN oc_track_topshop_apostoles a ON (a.extrastring1 = td.barcode_scan OR  a.doctrn_id = td.barcode_scan ) ";
					}else{
						$sql.="	LEFT JOIN oc_track_topshop_apostoles a ON a.doctrn_id = td.barcode_scan ";
					}
					
					$sql.="	LEFT JOIN oc_address ad ON ad.address_id = c2.address_id 
							LEFT JOIN oc_zone z ON z.zone_id=ad.zone_id

						WHERE 1=1";
					if(strpos($barcode_scan, 'SUPERHB-') !== false){	
						$sql .=" AND t.mega_voucher ='" . $this->db->escape($barcode_scan) . "'
								AND t.track_id_group = '" . $this->request->get['track_id_group'] . "'
								GROUP BY t.mega_voucher"; 
					}elseif(strpos($barcode_scan, 'HB-') !== false){	
						$sql .=" AND t.track_id_group = '".$this->request->get['track_id_group']."'
								GROUP BY td.barcode_scan"; 
					}else{
						$sql .=" AND  td.barcode_scan ='" . $this->db->escape($barcode_scan) . "'
								AND t.track_id_group = (select max(track_id_group) from oc_track_details where barcode_scan ='" . $this->db->escape($barcode_scan) . "')
								GROUP BY td.barcode_scan";
					}
					/*panta to teleutaio*/
					$sql.=" ORDER BY td.track_id ";
			//var_dump($sql);exit;
			if ($debug == true)
			{
				$log->write('SQL:'.$sql);
			}
			//echo $sql;exit;
			$customer_data= $this->db->query($sql)->row;
		}
		
		if ($debug == true)
		{
			$log->write('customer_data:'.print_r($customer_data,true));
		}
		//var_dump($barcode_scan);exit;
		if ($barcode_scan=='41056781')
		{
			var_dump($custom_headers);
			var_dump($customer_data);
		}
		if ($customer_data)
		{
			
			if (isset($customer_data['tr_pollapla']) && !empty($customer_data['tr_pollapla']))
			{
				$packlist_of_pl1 = $customer_data['tr_pollapla'];
			}
			
			
			$companyLocationCode = 'GL001';
			$PartnerLocationCode = 'ZAC001';
			
			if ($customer_data['metaforeas_id'] == 4) {
				$companyLocationCode = 'GLZ';
			}
			
		
			if (empty($customer_data['track_id_group']) && empty($customer_data['customer_to_name']))
			{
				var_dump('LATHOS STOIXEIA');exit;
			}
			if (!empty($customer_data['swsto_gl_code_id']))
			{
				$PartnerLocationCode = $customer_data['swsto_gl_code_id'];
			}else{
				
				var_dump('1.LATHOS STORE_ID');exit;
			}
			
			if ($barcode_scan=='41056781')
			{
				var_dump('companyLocationCode',$companyLocationCode);
				var_dump('PartnerLocationCode',$PartnerLocationCode);
			}
			$intenal_barcode = $barcode_scan;
			#malakia oikonomakis o korydallos otan estelne se eshop eskage Invlid partner Location
			if ($companyLocationCode=='GLZ' && $PartnerLocationCode=='104' && $customer_data['email']=='apothikieshop@zakcret.gr')
			{
				$intenal_barcode = 'internal-barcode1024145';
			}
			
			$swsto_gl_code_id_to = $customer_data['swsto_gl_code_id_to'];
			
			//var_dump($barcode_scan);exit;
			$data = array(
				'Barcode' 				=> $barcode_scan ,
				'DocumentDate' 			=> date("d-m-Y"),
				'TransactionStatusCode' => 1000,
				'CompanyLocationCode' 	=> $companyLocationCode,
				'DocumentNo' 			=> $customer_data['track_id_group'],
				'DocumentDescription' 	=> 'Τιμολόγιο Πώλησης - Δελτίο αποστολής',
				'TotalPackages' 		=> 1,
				'TotalCollectionValue' 	=> 0,
				'TotalTransactionCost' 	=> 0,
				'DocumentValue1' 		=> 0,
				'DocumentValue3' 		=> 0,
				'DocumentValue2' 		=> 0,
				'DocumentValue4' 		=> 0,
				'DocumentValue5' 		=> 0,
				'PartnerLocationCode' 	=> $PartnerLocationCode, #απο που φεύγει
				'PickupDatefrom' 		=> date("d-m-Y"),
				'PickupDateto' 			=> date("d-m-Y"),
				'PickupTimefrom' 		=> "01-01-1900 07:00:00",
				'PickupTimeto' 			=> "01-01-1900 23:00:00",
				'DeliveryDatefrom' 		=> date("d-m-Y"),
				'DeliveryDateto' 		=> date("d-m-Y"),
				'DeliveryTimefrom' 		=> "01-01-1900 08:00:00",
				'DeliveryTimeTo' 		=> "01-01-1900 19:00:00",
				'DeliveryInstructions' 	=> (!empty($packlist_of_pl1) ?  substr($packlist_of_pl1, 0, 199) : 'NA'),
				'DeliveryComments' 		=> 'Παραλαβή automated by tracking.zakcret.gr',
				'CustomerCode' 			=> $customer_data['customer_to_name'],
				'CustomerName' 			=> $customer_data['customer_to_name']. ' ('.$swsto_gl_code_id_to.')',
				'CustomerAddress' 		=> $customer_data['address_1'] ,
				'CustomerAddressNumber' => "0",
				'CustomerCity' 			=> $customer_data['city'],
				'CustomerState' 		=> $customer_data['state'],
				'CustomerCountry' 		=> "ΕΛΛΑΔΑ",
				'CustomerPost' 			=> $customer_data['postcode'],
				'CustomerMobile' 		=> $customer_data['telephone'],
				'CustomerPhone' 		=> $customer_data['telephone'],
				'CustomerFloor' 		=> 0,
				'CustomerGender'		=> null,
				'CustomerEmail' 		=> $customer_data['email'],
				'RouteGroup' 			=> null,
				'RouteGroupOrder' 		=> null,
				'IsFlexibleCollection' => "true",
				'Detail' => array
							(
								array(
									'Barcode' 	=> $barcode_scan,
									'Packages' 	=> 1,
									'TransactionCost' => 0, 
									'Length' 	=> 0,
									'Height' 	=> 0,
									'Width' 	=> 0,
									'DocumentValue1' => 0,
									'DocumentValue2' => 0,
									'DocumentValue3' => 0,
									'DocumentValue4' => 0,
									'DocumentValue5' => 0,
									'TransactionStatusCode' => 1000,
									'CompanyLocationCode' 	=> $companyLocationCode,
								)
							)
							
			);
			if ($customer_data['metaforeas_id'] == 4) {
				if (isset($packlist_of_pl1) && !empty($packlist_of_pl1))
				{
					$explode_paks = explode(',',$packlist_of_pl1);
					if($this->customer->getId() != 46 && $this->customer->getId() != 48)
					{
						foreach ($explode_paks as $pak)
						{
							$data['Detail'][] = [
								'Barcode'               => $pak,
								'Packages'              => 1,
								'TransactionCost'       => 0,
								'Length'                => 0,
								'Height'                => 0,
								'Width'                 => 0,
								'DocumentValue1'        => 0,
								'DocumentValue2'        => 0,
								'DocumentValue3'        => 0,
								'DocumentValue4'        => 0,
								'DocumentValue5'        => 0,
								'TransactionStatusCode' => 1000,
								'CompanyLocationCode'   => $companyLocationCode, 
								'materialcode'          => 'internal-Customer',
								'materialdescription'   => 'Internal Address',
							];
						}
					}
				}else{
					//στελναμε δυο φορες το ιδιο barcode στα details αν δεν ειναι πλ1
					$firstBarcode = $data['Detail'][0]['Barcode'];
					//var_dump($firstBarcode);exit;
					if ($intenal_barcode != $firstBarcode) {
						$data['Detail'][] = [
							'Barcode'               => $intenal_barcode,
							'Packages'              => 1,
							'TransactionCost'       => 0,
							'Length'                => 0,
							'Height'                => 0,
							'Width'                 => 0,
							'DocumentValue1'        => 0,
							'DocumentValue2'        => 0,
							'DocumentValue3'        => 0,
							'DocumentValue4'        => 0,
							'DocumentValue5'        => 0,
							'TransactionStatusCode' => 1000,
							'CompanyLocationCode'   => $companyLocationCode, 
							'materialcode'          => 'internal-Customer',
							'materialdescription'   => 'Internal Address',
						];
					 }
				}
			}
			if ($debug == true)
			{
				$log->write('before callApi:'.print_r($data,true));
			}
			if ($barcode_scan=='TR-53373')
			{
				//var_dump($data);exit;
				$json = '{"success":true,"statusCode":200,"message":"Success.","result":{"masterVoucher":"ZKC-0000003049","subVouhers":["ZKC-0000003049-0013"],"elapsedTimeMs":66011.0,"barcode":"ZKC-0000003049"}}';
				$response['http_code'] = 200;
				$response['data'] = json_decode($json,true);
			}else{
				if (POST_GL==1)
				{
					$response = $this->tracking->callApi($url,'POST',$data,$custom_headers);
				}else{
					#TEST
					$prefix = "TEST-";
					$randomNumber = rand(1000, 9999999); // Παράγει αριθμό μεταξύ 1000 και 9999
					$voucher_courier = $prefix . $randomNumber;
					$json = '{"success":true,"statusCode":200,"message":"Success.","result":{"masterVoucher":"'.$voucher_courier.'","subVouhers":[],"elapsedTimeMs":66011.0,"barcode":"'.$barcode_scan.'"}}';
					$response['http_code'] = 200;
					$response['data'] = json_decode($json,true);
				}
			}
			
			if ($debug == true)
			{
				$log->write('after callApi:'.print_r($response,true));
			}
			if ($barcode_scan=='TR-53373')
			{
				var_dump($response);
			}
		
			//var_dump($response);exit;
			if ($response['http_code']==200)
			{
				if ($response['data']['statusCode']==400)
				{
					//echo $response["data"]['message'];exit;
					$voucher_courier = $response["data"]['message'];
				}else{
					$voucher_courier = $response['data']['result']['masterVoucher'];
				}
			}
		}
			
		
		
		if ($debug == true)
		{
			$log->write('final voucher_courier:'.$voucher_courier);
			$log->write('final packlist_of_pl1:'.$packlist_of_pl1);
			$log->write('final barcode_scan:'.$barcode_scan);
		}
		
		//periptosi pou sta HB kai ta SUPERHB to voucher_courier den einai keno apo lathos
		if(strpos($barcode_scan, 'HB-') !== 0 && strpos($barcode_scan, 'SUPERHB-') !== 0){
			//var_dump('edw');exit;
			if (!empty($voucher_courier) && !empty($packlist_of_pl1) ) {
			
				if ($barcode_scan=='TR-53373')
				{
					var_dump('final',$voucher_courier,$packlist_of_pl1,$barcode_scan);
				}
				if (isset($customer_data['tr_pollapla']) && !empty($customer_data['tr_pollapla']))
				{
					$explode_paks = explode(',',$packlist_of_pl1);
					//var_dump($explode_paks);exit;
					foreach ($explode_paks as $pak)
					{								
						
						$this->db->query("
										UPDATE oc_track_details
											SET 
											voucher_zakcret = '" .$voucher_courier . "' 
											WHERE topshop_doctrn_id = '" . $pak ."'
											AND track_id_group = '" . (int)$track_id_group . "'");
									
					}
				}
				//echo 'telos';exit;

			}
		}
	
		return $voucher_courier;
	}
	
	public function changeMetaforea() 
	{
		$track_id_group = $this->request->get['track_id_group'];
		$track_id = $this->request->get['track_id'];
		$barcode_scan = $this->request->get['barcode_scan'];
		$metaforeas_apo = $this->request->get['metaforeas_apo'];
		$metaforeas_se = $this->request->get['metaforeas_se'];
		
		//var_dump('track_id_group:'.$track_id_group,'track_id:'.$track_id,'metaforeas_apo:'.$metaforeas_apo,'metaforeas_se:'.$metaforeas_se);
		
		if ($track_id_group)
		{
			//$this->db->query("INSERT INTO oc_track_master SELECT * FROM oc_track_master WHERE track_id_group = ".(int)$track_id_group);
			$this->db->query("INSERT INTO `oc_track_master`(`track_group_status_id`, `customer_id_from`, `metaforeas_id`, `sxolia`, `ip_address`, `ypeuthinos_name`, `metaforeas_voucher`, `state`, `date_added`, `date_modified`, `customer_id_modified`, `customer_id_added`)
			SELECT `track_group_status_id`, `customer_id_from`, `metaforeas_id`, `sxolia`, `ip_address`, `ypeuthinos_name`,  `metaforeas_voucher`, `state`, `date_added`, `date_modified`, `customer_id_modified`, `customer_id_added` FROM oc_track_master WHERE track_id_group = ".(int)$track_id_group);

			$track_id_group_new = (int)$this->db->getLastId();
			
			if ($track_id_group_new)
			{
				$this->db->query("UPDATE oc_track_master SET metaforeas_id=".(int)$metaforeas_se." WHERE  track_id_group = ".(int)$track_id_group_new ." AND metaforeas_id = ".(int)$metaforeas_apo);
				
				$results = $this->db->query("SELECT * FROM oc_track_details_trans  WHERE track_id_group =". $track_id_group ." AND track_id=".(int)$track_id)->rows;
				foreach ($results as $result)
				{
					//var_dump($result);exit;
					$this->db->query("UPDATE oc_track_master_trans SET track_id_group=".(int)$track_id_group_new." WHERE   detail_trans_id = ".(int)$result['detail_trans_id']);
				}
				
				$this->db->query("UPDATE oc_track_details SET track_id_group=".(int)$track_id_group_new." WHERE track_id_group =". $track_id_group ." AND track_id=".(int)$track_id);
				
				$this->db->query("UPDATE oc_track_details_trans SET track_id_group=".(int)$track_id_group_new." WHERE track_id_group =". $track_id_group ." AND track_id=".(int)$track_id);
				
				$this->db->query("UPDATE oc_track_master SET sxolia=CONCAT(sxolia ,'".'.Μεταφορά track_id '.(int)$track_id .' Από :'.(int)$metaforeas_apo .'=>'.(int)$metaforeas_se.'[νέο track_id_group:'.$track_id_group_new.']'."') WHERE  track_id_group = ".(int)$track_id_group ." AND metaforeas_id = ".(int)$metaforeas_apo);
				$this->db->query("UPDATE oc_track_master SET sxolia='".'.Μεταφορά track_id '.(int)$track_id .' Από :'.(int)$metaforeas_apo .'=>'.(int)$metaforeas_se.' [παλιό track_id_group:'.$track_id_group.']'."' WHERE  track_id_group = ".(int)$track_id_group_new ." AND metaforeas_id = ".(int)$metaforeas_se);
				
				if ($metaforeas_se==2 || $metaforeas_se==4)
				{
					$new_voucher_courier = $this->postGLVoucher($barcode_scan,$metaforeas_se);
					if (!empty($new_voucher_courier)) {
						$this->db->query("
							UPDATE oc_track_details
								SET voucher_courier = '" .$barcode_scan . "',
								voucher_zakcret = '" .$new_voucher_courier . "'
								WHERE track_id = " . (int)$track_id . "
						");
					}

				}
				
			}
			
		}
		//echo 'neo $track_id_group_new '.$track_id_group_new;
		$this->response->redirect($this->url->link('tracking/trackingsa/deltio','track_id_group='.$track_id_group_new.'&pdf=1',true)); 
		exit;
		
	}
	public function check_api_metaforea() 
	{
		//http://localhost/tracking.gr/index.php?route=tracking/trackingsa/check_api_metaforea&metaforeas_id=4
		//http://localhost/tracking.gr/index.php?route=tracking/trackingsa/check_api_metaforea&metaforeas_id=4&voucher_courier=1248249
		$metaforeas_id = $this->request->get['metaforeas_id'];
		if (isset($this->request->get['voucher_courier']) && !empty($this->request->get['voucher_courier']))
		{
			$voucher_courier = $this->request->get['voucher_courier'];
		}
		
		//var_dump('edw');exit;
		/*
		1	Οδηγοί Zakcret	0	1		0
		2	GL Courier	0	1	https://track.glmetaforiki.gr/TransactionTracking?id=	1
		3	Γενική Ταχυδρομική	0	1	https://www.taxydromiki.gr/track/	1
		4	GL Μεταφορική	0	1		3
		5	Courier Center	0	1	https://www.courier.gr/track/result/?tracknr=	1
		*/
		if ($metaforeas_id)
		{
			if($metaforeas_id == 4){
				$sql ="SELECT 
					
					DISTINCT td.voucher_zakcret,
					tm.date_added,
					td.voucher_courier,
					td.track_id,
					td.track_status_id,
					td.track_id_group,
					tm.track_group_status_id,
					m.name as metaforeas_name,
					tm.metaforeas_id
                FROM oc_track_details td
					INNER JOIN oc_track_master tm ON tm.track_id_group=td.track_id_group
					INNER JOIN oc_track_param_metaforeas m ON m.metaforeas_id=tm.metaforeas_id and m.type=1
                WHERE tm.track_group_status_id >= 20 
						AND tm.track_group_status_id != 200 
						AND td.voucher_zakcret like '%ZKC-0%'
						/* AND td.track_status_id = 34  */
						AND tm.date_added >= '2026-03-15 00:00:00'
						AND NOT exists (select 1 from oc_track_topshop_apostoles where doctrn_id=td.voucher_courier and ap_xwros_to=78)
						AND NOT exists (select 1 from oc_track_details where track_id= td.track_id and track_status_id=35)
						AND NOT exists (select 1 from oc_track_gl_api where track_id= td.track_id and DATE(NOW()) >= DATE(date_added) )
						 /*AND tm.date_added >= NOW() - INTERVAL 3 DAY */
						AND tm.metaforeas_id='4' 
							/* AND td.track_id_group = 60434 */
						
						";
			}else{
				if ($metaforeas_id==5)
				{
					$sql ="SELECT 
								DISTINCT td.voucher_courier,
								td.track_id,
								td.track_id_group,
								tm.track_group_status_id,
								m.name as metaforeas_name,
								tm.metaforeas_id
							FROM oc_track_details td
								INNER JOIN oc_track_master tm ON tm.track_id_group=td.track_id_group
								INNER JOIN oc_track_param_metaforeas m ON m.metaforeas_id=tm.metaforeas_id and m.type=1
							WHERE tm.track_group_status_id > 20 
								AND tm.track_group_status_id != 200 
									AND NOT exists (select 1 from oc_track_details where track_id= td.track_id and track_status_id=33)
									 AND td.voucher_courier not like '%TR%'
									AND td.voucher_courier not like '%HB%'
									AND tm.date_added >= '2026-03-15 00:00:00'
									AND tm.date_added >= NOW() - INTERVAL 3 DAY 
									AND tm.metaforeas_id=5";
				}
				if ($metaforeas_id==3)
				{
					$sql ="SELECT 
								DISTINCT td.voucher_courier,
								td.track_id,
								td.track_id_group,
								tm.track_group_status_id,
								m.name as metaforeas_name,
								tm.metaforeas_id
							FROM oc_track_details td
								INNER JOIN oc_track_master tm ON tm.track_id_group=td.track_id_group
								INNER JOIN oc_track_param_metaforeas m ON m.metaforeas_id=tm.metaforeas_id and m.type=1
							WHERE tm.track_group_status_id > 20 
								AND tm.track_group_status_id != 200 
									AND NOT exists (select 1 from oc_track_details where track_id= td.track_id and track_status_id=32)
									 AND td.voucher_courier not like '%TR%'
									AND td.voucher_courier not like '%HB%'
									AND tm.date_added >= '2026-03-15 00:00:00'
									AND tm.date_added >= NOW() - INTERVAL 3 DAY 
									AND tm.metaforeas_id=3";
				}
			}		
			if (isset($this->request->get['voucher_courier']) && !empty($this->request->get['voucher_courier']))
			{
				
				//echo $voucher_courier; // Έξοδος: 5111042646 
			
				$sql .=" AND td.voucher_courier='". $this->request->get['voucher_courier']."' " ;
			}else{
				$sql .=" AND td.voucher_courier<>'' ";
			}
			if($metaforeas_id == 4){
				$sql .=" group by td.voucher_courier,voucher_zakcret,track_id ";
			}
		
            $sql .=" ORDER BY tm.track_id_group ASC LIMIT 200";
			
			//echo $sql;exit;
			$results = $this->db->query($sql)->rows;
				
	
			//var_dump($results);exit;
			$message ='';
			if(!empty($results) && $metaforeas_id)
			{
				foreach ($results as $result)
				{
			//var_dump($result);exit;
				//gt
					if ($result['metaforeas_id'] ==3 && $result['track_group_status_id'] != 200)
					{
						
						#case geniki taxydromiki me pollapla deltia se mia apostoli
						if (1==1)
						{
							$voucher_courier = $result['voucher_courier'];
							$voucher_courier = strtok($voucher_courier, '.'); 
						}else{
							$voucher_courier = $result['voucher_courier'];
						}
						#isws den prepei na tin tsekaroume
						
						$response = $this->voucherGenikiMetaforiki($voucher_courier,$result['track_id'],$result['track_id_group']);
						//var_dump($response);exit;

						$message = '<strong>Voucher:'.$result['voucher_courier']. ' (track_id:'. $result['track_id'].')</strong></br>';
						//var_dump($response['detail_response']);exit;

						
						if ($response['detail_response'] == '200' ) {
							$message .= "Επιτυχής ενημέρωση detail status σε ολοκληρώθηκε";
						
						} else if ($response['master_response'] == '200') {
							$message .= "Επιτυχής ενημέρωση master status σε ολοκληρώθηκε";
						} 
						/*$decodedData = json_decode(json_encode($response), true); // true for associative array
						// Re-encode the PHP object into a new JSON string with pretty printing and unescaped unicode/slashes
						// JSON_UNESCAPED_UNICODE and JSON_UNESCAPED_SLASHES flags help display Greek characters and slashes correctly.
						$pretty_json = json_encode($decodedData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);*/

						$data['running'][] = [
							'voucher_courier' => $response['courier_response']['voucher_courier'],
							'delivered'       =>$response['courier_response']['delivered'],
							'status_text'     => $response['courier_response']['status_text'],
							'message'         => $message,
							'response'        => $response['courier_response']['pretty']
						];
					}							
					//if ( $metaforeas_id==4 && $result['track_group_status_id'] != 200)
					if ( $metaforeas_id==4 )
					{
						$response = $this->voucherGLMetaforiki($result['voucher_courier'],$result['track_id'],$result['track_id_group']);
						//var_dump($response);exit;

						/*$message = 'Voucher:'.$result['voucher_courier']. ' (track_id:'. $result['track_id'].')';
						//var_dump($response['detail_response']);exit;

						//var_dump($response);exit;
						if (isset($detail_response['detail_response']) && $response['detail_response'] == '200' ) {
							$message .= "Επιτυχής ενημέρωση detail status σε ολοκληρώθηκε";
							
						} else if (isset($detail_response['master_response']) && $response['master_response'] == '200') {
							$message .= "Επιτυχής ενημέρωση master status σε ολοκληρώθηκε";
						} else {
							
							$message .= "response: " . print_r($response, true);
						}

						//var_dump($response);exit;
						$data['running'][] = [
						'voucher_courier'  	=> $response['courier_response']['response']['voucherInfos'][0]['vouchernumber'],
						'status_code'		=> $response['courier_response']['response']['voucherInfos'][0]['statuscode'],
						'delivered'        	=> $response['courier_response']['delivered'],
						'status_text'      	=> $response['courier_response']['status_text'],
							'message'       => $message
						];	*/
						$message = '<strong>Voucher:'.$result['voucher_zakcret'].' | '. $result['voucher_courier']. ' (track_id:'. $result['track_id'].')</strong></br>';
						//var_dump($response);exit;

						
						if ($response['detail_response'] == '200' ) {
							$message .= "Επιτυχής ενημέρωση detail status σε ολοκληρώθηκε";
						
						} else if ($response['master_response'] == '200') {
							$message .= "Επιτυχής ενημέρωση master status σε ολοκληρώθηκε";
						} 
						$decodedData = json_decode(json_encode($response), true); // true for associative array
					
						$pretty_json = json_encode($decodedData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
						//var_dump($response);exit;
						/*voucherInfos": [
							{
								"vouchernumber": "1248249",
								"statuscode": "2000",
								"statusdescription": "ΠΑΡΑΛΑΒΗ ΑΠΟ ΣΥΝΕΡΓΑΤΗ",
								"date": "02-04-2026 08:01:58"
							}
						],*/
						$data['running'][] = [
							'voucher_courier'  	=> $response['courier_response']['response']['voucherInfos'][0]['vouchernumber'],
							'status_code'		=> $response['courier_response']['response']['voucherInfos'][0]['statuscode'],
							'date_pickup'		=> $response['courier_response']['response']['voucherInfos'][0]['date'],
							'delivered'       =>$response['courier_response']['delivered'],
							'status_text'     => $response['courier_response']['status_text'],
							'message'         => $message,
							'response'        => $pretty_json
						];

						
					}
					if ($metaforeas_id==5 && $result['track_group_status_id'] != 200)
					{
						#case courier center me pollapla deltia se mia apostoli
						if (1==1)
						{
							$voucher_courier = $result['voucher_courier'];
							$voucher_courier = strtok($voucher_courier, '.'); 
						}else{
							$voucher_courier = $result['voucher_courier'];
						}
						#isws den prepei na tin tsekaroume
						$response = $this->voucherCCMetaforiki($voucher_courier,$result['track_id'],$result['track_id_group']);
						//var_dump($response);exit;

						/*$message = 'Voucher:'.$result['voucher_courier']. ' (track_id:'. $result['track_id'].')';
						//var_dump($response['detail_response']);exit;

						//var_dump($response);exit;
						if (isset($detail_response['detail_response']) && $response['detail_response'] == '200' ) {
							$message .= "Επιτυχής ενημέρωση detail status σε ολοκληρώθηκε";
							
						} else if (isset($detail_response['master_response']) && $response['master_response'] == '200') {
							$message .= "Επιτυχής ενημέρωση master status σε ολοκληρώθηκε";
						} else {
							
							$message .= "response: " . print_r($response, true);
						}

						//var_dump($response);exit;
						$data['running'][] = [
						'voucher_courier'  => $response['courier_response']['response']['TrackingList'][0]['StationName'],
						'status_code'=>$response['courier_response']['response']['TrackingList'][0]['Note'],
						'delivered'        =>$response['courier_response']['delivered'],
						'status_text'      => $response['courier_response']['status_text'],
							'message'          => $message
						];	*/
						$message = '<strong>Voucher:'.$result['voucher_courier']. ' (track_id:'. $result['track_id'].')</strong></br>';
						//var_dump($response['detail_response']);exit;

						
						if ($response['detail_response'] == '200' ) {
							$message .= "Επιτυχής ενημέρωση detail status σε ολοκληρώθηκε";
						
						} else if ($response['master_response'] == '200') {
							$message .= "Επιτυχής ενημέρωση master status σε ολοκληρώθηκε";
						} 
						$decodedData = json_decode(json_encode($response), true); // true for associative array
					
						$pretty_json = json_encode($decodedData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
						//var_dump($response['courier_response']['response']['TrackingList'][0]['StationName']);exit;
						$data['running'][] = [
							'voucher_courier'  => $response['courier_response']['response']['TrackingList'][0]['StationName'] ?? '',
							'status_code'		=>$response['courier_response']['response']['TrackingList'][0]['Note'] ?? '',
							'delivered'       =>$response['courier_response']['delivered'] ?? '',
							'status_text'     => $response['courier_response']['status_text'] ?? '',
							'message'         => $message,
							'response'        => $pretty_json
						];						
					}
				
				}
			}
			else
			{
				$message = "Έχει ήδη τρέξει το script για αυτή τη μεταφορική.";
				$data['running'][] = [
					'message' 			=> $message
				
				];
				
			}
		}
		
		$data['header'] = $this->load->controller('common/header');
		$data['footer'] = $this->load->controller('common/footer');

		// render twig
		$this->response->setOutput($this->load->view('tracking/check_api_metaforeis', $data));
	}
	
	public function tracking_voucher_checks() {

		$this->load->model('tracking/trackingsa');
		$check_doubles = $this->model_tracking_trackingsa->checkDoubles();
		$check_no_voucher = $this->model_tracking_trackingsa->checkNoVoucher();
		$check_special_chars = $this->model_tracking_trackingsa->checkSpecialChars();
		$html  = '<h2>Tracking Checks Report</h2>';
		$html .= '<p><strong>Date:</strong> ' . date('Y-m-d H:i:s') . '</p><hr>';
		$html .= '<h3>1) Διπλές</h3>';
		$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">';
		$html .= '<tr>
					<th>track_id</th>
					<th>track_id_group</th>
					<th>barcode_scan</th>
					<th>voucher_courier</th>
					<th>date_added</th>
				</tr>';

		foreach ($check_doubles as $row) {
			$html .= '<tr>';
			$html .= '	<td>'.$row['track_id'].'</td>';
			$html .= '	<td>'.$row['track_id_group'].'</td>';
			$html .= '	<td>'.$row['barcode_scan'].'</td>';
			$html .= '	<td>'.$row['voucher_courier'].'</td>';
			$html .= '	<td>'.$row['date_added'].'</td>';
			$html .= '</tr>';
		}

		$html .= '</table><hr>';
		$html .= '<h3>2) No Voucher</h3>';
		$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">';
		$html .= '	<tr>
						<th>metaforeas_id</th>
						<th>track_id</th>
						<th>track_id_group</th>
						<th>barcode_scan</th>
						<th>date</th>
						<th>from</th>
						<th>to</th>
						<th>branch</th>
					</tr>';

		foreach ($check_no_voucher as $row) {
			$html .= '<tr>';
			$html .= '	<td>'.$row['metaforeas_id'].'</td>';
			$html .= '	<td>'.$row['track_id'].'</td>';
			$html .= '	<td>'.$row['track_id_group'].'</td>';
			$html .= '	<td>'.$row['barcode_scan'].'</td>';
			$html .= '	<td>'.$row['detail_date_added'].'</td>';
			$html .= '	<td>'.$row['from_firstname'].' '.$row['from_lastname'].'</td>';
			$html .= '	<td>'.$row['to_firstname'].' '.$row['to_lastname'].'</td>';
			$html .= '	<td>'.$row['swsto_branch_id_to_descr'].'</td>';
			$html .= '</tr>';
		}

		$html .= '</table><hr>';
		$html .= '<h3>3) Special Chars - Topshop Apostoles</h3>';
		$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">';
		$html .= '<tr>
					<th>doctrn_id</th>
					<th>voucher</th>
					<th>code</th>
					<th>name</th>
					<th>date</th>
				</tr>';

		foreach ($check_special_chars['topshop_apostoles'] as $row) {
			$html .= '<tr>';
			$html .= '<td>'.$row['doctrn_id'].'</td>';
			$html .= '<td>'.$row['voucher_courier'].'</td>';
			$html .= '<td>'.$row['voucher_courier_code'].'</td>';
			$html .= '<td>'.$row['voucher_courier_name'].'</td>';
			$html .= '<td>'.$row['date_added'].'</td>';
			$html .= '</tr>';
		}

		$html .= '</table><hr>';
		$html .= '<h3>Special Chars</h3>';
		$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">';

		$html .= '<tr>
			<th>track_id</th>
			<th>group</th>
			<th>barcode</th>
			<th>voucher</th>
			<th>date</th>
		</tr>';

		foreach ($check_special_chars['track_details'] as $row) {
			$html .= '<tr>';
			$html .= '	<td>'.$row['track_id'].'</td>';
			$html .= '	<td>'.$row['track_id_group'].'</td>';
			$html .= '	<td>'.$row['barcode_scan'].'</td>';
			$html .= '	<td>'.$row['voucher_courier'].'</td>';
			$html .= '	<td>'.$row['date_added'].'</td>';
			$html .= '</tr>';
		}

		$html .= '</table>';
		$subject = 'Tracking checks report ' . date('Y-m-d H:i:s');
		$mail = new Mail($this->config->get('config_mail_engine'));
		$mail->parameter = $this->config->get('config_mail_parameter');
		$mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
		$mail->smtp_username = $this->config->get('config_mail_smtp_username');
		$mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'),ENT_QUOTES,'UTF-8');
		$mail->smtp_port = $this->config->get('config_mail_smtp_port');
		$mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');
		$mail->setTo('i.kalogirou@zakcret.gr');
		$mail->setFrom($this->config->get('config_email'));
		$mail->setSender(html_entity_decode($this->config->get('config_name'), ENT_QUOTES, 'UTF-8'));
		$mail->setSubject($subject);
		$mail->setHtml($html);
		$mail->send();
		$this->response->setOutput("Email sent!\n");
	}
	
	public function new_mega_master() 
	{
		$create_hub_master_voucher = 0;
		if (isset($this->request->get['hub']))
		{
			$create_hub_master_voucher = (int)$this->request->get['hub'];
		}
		//var_dump($this->request->post);exit;
		if ( ($this->request->server['REQUEST_METHOD'] == 'POST' && $this->validate_mega_master()==true) || $create_hub_master_voucher==1 ) 
		{
			//var_dump('mesa',$this->request->post);exit;
			if(isset($this->request->get['track_id_group'] ) && !empty($this->request->get['track_id_group']))
			{
				$track_id_group = $this->request->get['track_id_group'];
				//var_dump($this->request->post['track_id_group']);exit;
				$sql = "SELECT GROUP_CONCAT(concat(\"'\",barcode_scan,\"'\")) as new_master_voucher_deltia FROM oc_track_details WHERE track_id_group= '".$track_id_group."' AND barcode_scan IS NOT NULL AND barcode_scan != ''";
				$result = $this->db->query($sql)->row;
				
				//response from gl:
				
				/*$mega_voucher_courier = 'TR-'.$this->request->get['track_id_group'];
				//$this->postGLVoucher($voucher_courier ,$results[0]['metaforeas_id']);
				#μαζικά
				$track_group_status_id = 20;
				
				*/
				if ( isset($result['new_master_voucher_deltia']) && !empty($result['new_master_voucher_deltia'] ) )
				{
					//0000074612,0000074664
					#μαζικά
					#46.Εshop Αποθήκη Γ[47]
					#split endiameso
					if ((!isset($this->request->post['hub_id_to']) || empty($this->request->post['hub_id_to'])) && $this->customer->getGroupId() == 4 && $create_hub_master_voucher==1)
					{
						//edw prepei na brw to customer_id_to apo to details
						$sql_check = "SELECT DISTINCT td.customer_id_to FROM oc_track_details td WHERE td.track_id_group= '".$track_id_group."'";
						$results_check = $this->db->query($sql_check)->rows;
					
						if (count($results_check)>1)
						{
							echo 'ΠΡΟΣΟΧΗ ΔΕΝ ΕΙΝΑΙ Ο ΙΔΙΟΣ ΠΕΛΑΤΗΣ ΠΡΟΟΡΙΣΜΟΥ';exit;
						}elseif (count($results_check)==1){
							$sql_c = "SELECT TRIM(CONCAT(firstname, ' ', lastname)) AS customer_name_to
										FROM oc_customer  
										WHERE customer_id= '".$results_check[0]['customer_id_to']."'";
							$result_c = $this->db->query($sql_c)->row;
								
							$hub_id_to = $results_check[0]['customer_id_to'];
							$mega_hub_id_name_selected = $result_c['customer_name_to'];
						
						}else{
							
							echo 'ΠΡΟΣΟΧΗ ΔΕΝ ΒΡΕΘΗΚΕ Ο ΠΕΛΑΤΗΣ ΠΡΟΟΡΙΣΜΟΥ';exit;
							
						
						}
					}else{
						
						$split_hub = explode('.',$this->request->post['hub_id_to']);
					
						$hub_id_to = $split_hub[0];
						$mega_hub_id_name_selected = $split_hub[1];
					}
					
					if($this->customer->getGroupId() == 4 && $create_hub_master_voucher==1 ){
			
			
						$mega_voucher_courier = 'HB-'.$track_id_group;
						$this->db->query("
						UPDATE oc_track_master
							SET mega_hub_id_to = '".$hub_id_to."',
							mega_voucher_sxolia =  '',
							mega_voucher ='" .$mega_voucher_courier . "'
							WHERE track_id_group = '" . $track_id_group . "'
						");
					}else{
					
						$mega_voucher_courier = 'TR-'.$track_id_group;
						$this->db->query("
						UPDATE oc_track_master
							SET mega_hub_id_to = '" . $hub_id_to . "',
							mega_voucher_sxolia =  '" . $this->request->post['mega_voucher_sxolia'] . "',
							mega_hub_id_name_selected =  '" . $mega_hub_id_name_selected . "',
							mega_voucher ='" .$mega_voucher_courier . "'
							WHERE track_id_group = '" . $track_id_group . "'
						");
					}
					//var_dump($mega_voucher_courier);exit;
					$metaforeas_id = 4; //GL_Metaforiki 
					//SOSOSOSOSO DEN MPAINEI POTE ΟΤΑΝ ΚΑΝΕΙ ΑΠΟ ΤΟ MODAL CREATE
					$new_voucher_courier = $this->postGLVoucher($mega_voucher_courier,$metaforeas_id,$result['new_master_voucher_deltia']);
					
					
					$sql = "SELECT * FROM oc_track_details WHERE track_id_group= '".$track_id_group."' AND barcode_scan IN (".$result['new_master_voucher_deltia'].")";
					//var_dump($result,$new_voucher_courier,$sql);exit;
					$rows = $this->db->query($sql)->rows;
					//var_dump('edw',$rows);exit;
					foreach ($rows as $row) 
					{
						
						
						if ($row['barcode_scan'] == $row['topshop_doctrn_id'] && $new_voucher_courier)
						{
							
							//periptosi pou sta HB kai ta SUPERHB to voucher_courier den einai keno apo lathos
							if($this->customer->getGroupId() == 4 && ( strpos($mega_voucher_courier, 'HB-') !== 0 &&
							strpos($mega_voucher_courier, 'SUPERHB-') !== 0) )
							{
							
								$found = $this->db->query("SELECT voucher_courier as master_voucher_arxiko FROM oc_track_details WHERE topshop_doctrn_id = " . (int)$row['topshop_doctrn_id']."  AND no_api=1 and voucher_courier LIKE 'TR-%' LIMIT 1")->row;
								//var_dump($found);exit;
								if (isset($found['master_voucher_arxiko']) && !empty($found['master_voucher_arxiko']))
								{
									$mega_voucher_courier = $found['master_voucher_arxiko'];
								}
							}
							
							if($this->customer->getGroupId() == 4 && $create_hub_master_voucher==1){
								
								$this->db->query("
										UPDATE oc_track_details
										SET 
											voucher_courier = '". $this->db->escape($mega_voucher_courier) . "',
											voucher_zakcret = '" . $this->db->escape($new_voucher_courier) . "',
											no_api = 2
										WHERE track_id_group = '" . (int)$track_id_group . "'
										  AND topshop_doctrn_id = " . (int)$row['topshop_doctrn_id'] . "
									");
									
							}else{
								$this->db->query("
										UPDATE oc_track_details
										SET 
											voucher_courier = 'TR-" . (int)$track_id_group . "',
											voucher_zakcret = '" . $this->db->escape($new_voucher_courier) . "',
											no_api = 1
										WHERE track_id_group = '" . (int)$track_id_group . "'
										  AND topshop_doctrn_id = " . (int)$row['topshop_doctrn_id'] . "
									");
							}

						
							
						}
						//var_dump('edw',$mega_voucher_courier, $new_voucher_courier);exit;
						
						$detail_trans_id = $this->tracking->insertDetailHistory($row['track_id'], $track_id_group, 34);
						$this->tracking->insertMasterHistory($track_id_group, 20, $detail_trans_id);
					}
						
				}
				$this->session->data['success'] = $this->language->get('text_success');
				
				$response = $this->createVoucherPdf($track_id_group);
				
				$this->response->redirect($this->url->link('tracking/trackingsa/deltio','track_id_group='.$track_id_group.'&pdf=1',true)); 
			}
		}
		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		}
		$data['header'] = $this->load->controller('common/header');
		$data['footer'] = $this->load->controller('common/footer');
		$this->deltio() ;	
	}
	public function super_mega_master_hub() 
	{
		$create_hub_master_voucher = 0;
		if (isset($this->request->get['hub']))
		{
			$create_hub_master_voucher = (int)$this->request->get['hub'];
		}
		//var_dump($create_hub_master_voucher);exit;
		if ( $create_hub_master_voucher==1 ) 
		{
			//var_dump('mesa',$this->request->get['track_id_group']);exit;
			if(isset($this->request->get['track_id_group'] ) && !empty($this->request->get['track_id_group']))
			{
				$track_id_group = $this->request->get['track_id_group'];
				//var_dump($this->request->post['track_id_group']);exit;
				$sql = "SELECT GROUP_CONCAT(concat(\"'\",barcode_scan,\"'\")) as new_master_voucher_deltia FROM oc_track_details WHERE track_id_group= '".$track_id_group."' AND barcode_scan IS NOT NULL AND barcode_scan != ''";
				$result = $this->db->query($sql)->row;
				//var_dump($result);exit;
				//response from gl:
				//array(1) { ["new_master_voucher_deltia"]=> string(227) 
				/*$mega_voucher_courier = 'TR-'.$this->request->get['track_id_group'];
				//$this->postGLVoucher($voucher_courier ,$results[0]['metaforeas_id']);
				#μαζικά
				$track_group_status_id = 20;
				
				*/
				//var_dump($result['new_master_voucher_deltia']);exit;
				if ( isset($result['new_master_voucher_deltia']) && !empty($result['new_master_voucher_deltia'] ) )
				{
					
					#μαζικά
					#46.Εshop Αποθήκη Γ[47]
					#split endiameso
					if ($this->customer->getGroupId() == 4 && $create_hub_master_voucher==1)
					{
						//edw prepei na brw to customer_id_to apo to details
						$sql_check = "SELECT DISTINCT td.customer_id_to FROM oc_track_details td WHERE td.track_id_group= '".$track_id_group."'";
						$results_check = $this->db->query($sql_check)->rows;
						if (count($results_check)>1)
						{
							echo 'ΠΡΟΣΟΧΗ ΔΕΝ ΕΙΝΑΙ Ο ΙΔΙΟΣ ΠΕΛΑΤΗΣ ΠΡΟΟΡΙΣΜΟΥ';exit;
						}elseif (count($results_check)==1){
							$sql_c = "SELECT TRIM(CONCAT(firstname, ' ', lastname)) AS customer_name_to
										FROM oc_customer  
										WHERE customer_id= '".$results_check[0]['customer_id_to']."'";
							$result_c = $this->db->query($sql_c)->row;
							
							$hub_id_to = $results_check[0]['customer_id_to'];
							$mega_hub_id_name_selected = $result_c['customer_name_to'];
						
						}else{
							
							echo 'ΠΡΟΣΟΧΗ ΔΕΝ ΒΡΕΘΗΚΕ Ο ΠΕΛΑΤΗΣ ΠΡΟΟΡΙΣΜΟΥ';exit;
							
						
						}
					
			
						$mega_voucher_courier = 'SUPERHB-'.$track_id_group;
						$this->db->query("
						UPDATE oc_track_master
							SET mega_hub_id_to = '".$hub_id_to."',
							mega_voucher_sxolia =  '',
							mega_voucher ='" .$mega_voucher_courier . "'
							WHERE track_id_group = '" . $track_id_group . "'
						");
					}
					
					$metaforeas_id = 4; //GL_Metaforiki 
					//SOSOSOSOSO DEN MPAINEI POTE ΟΤΑΝ ΚΑΝΕΙ ΑΠΟ ΤΟ MODAL CREATE
					
					$new_voucher_courier = $this->postGLVoucher($mega_voucher_courier,$metaforeas_id,$result['new_master_voucher_deltia']);
					
					//var_dump($result);exit;
					$sql = "SELECT * FROM oc_track_details WHERE track_id_group= '".$track_id_group."' AND barcode_scan IN (".$result['new_master_voucher_deltia'].")";
					//var_dump($result,$new_voucher_courier,$sql);exit;
					$rows = $this->db->query($sql)->rows;
					foreach ($rows as $row) 
					{
						

						if (!empty($row['barcode_scan']) && $row['topshop_doctrn_id']==0 && $new_voucher_courier && $row['no_api'] == 3 )
						{
						
							//var_dump('edw',$mega_voucher_courier);exit;
								
							$this->db->query("
									UPDATE oc_track_details
									SET 
										voucher_courier = '". $this->db->escape($mega_voucher_courier) . "',
										voucher_zakcret = '" . $this->db->escape($new_voucher_courier) . "'
									WHERE track_id_group = '" . (int)$track_id_group . "'
									  AND topshop_doctrn_id = " . (int)$row['topshop_doctrn_id'] . "
								");
						
						}
		
						if (!empty((int)$row['barcode_scan']) == $row['topshop_doctrn_id'] && $new_voucher_courier && $row['no_api'] == 2 )
						{
						
							//var_dump('edw',$mega_voucher_courier);exit;
								
							$this->db->query("
									UPDATE oc_track_details
									SET 
										voucher_courier = '". $this->db->escape($mega_voucher_courier) . "',
										voucher_zakcret = '" . $this->db->escape($new_voucher_courier) . "',
										no_api = '3'
									WHERE track_id_group = '" . (int)$track_id_group . "'
									  AND topshop_doctrn_id = " . (int)$row['topshop_doctrn_id'] . "
								");
						
						}
						$detail_trans_id = $this->tracking->insertDetailHistory($row['track_id'], $track_id_group, 34);
						$this->tracking->insertMasterHistory($track_id_group, 20, $detail_trans_id);
					}
						
				}
				$this->session->data['success'] = $this->language->get('text_success');
				
				$response = $this->createVoucherPdfSuper($track_id_group);
				
				$this->response->redirect($this->url->link('tracking/trackingsa/deltio','track_id_group='.$track_id_group.'&pdf=1',true)); 
			}
		}
		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		}
		$data['header'] = $this->load->controller('common/header');
		$data['footer'] = $this->load->controller('common/footer');
		$this->deltio() ;	
	}
	
	
	
	function createVoucherPdf($track_id_group,$pdf_preview=0) {
		
		require_once(DIR_SYSTEM . 'mpdf/vendor/autoload.php');

		// Δημιουργήστε ένα νέο instance της κλάσης mPDF
		// Χρησιμοποιώντας τις προεπιλεγμένες ρυθμίσεις, οι οποίες υποστηρίζουν UTF-8
		//$mpdf = new \Mpdf\Mpdf();
		
		// Οι διαστάσεις που θέλετε σε ίντσες (10cm x 16cm)
		$width_mm 	= 100; // 10 cm
		$height_mm 	= 160; // 16 cm

		$custom_format_mm = [$width_mm, $height_mm];

		// Καθορισμός του προσαρμοσμένου μεγέθους χαρτιού σε μορφή πίνακα [πλάτος, ύψος]
		// Η mPDF υποθέτει 'mm' by default, οπότε πρέπει να της πούμε ότι είναι ίντσες
		$custom_format = [$width_mm, $height_mm];
	
		// Δημιουργία του instance mPDF, περνώντας το format και τον προσανατολισμό ('P' για Portrait)
		$mpdf = new \Mpdf\Mpdf([
			'format' => $custom_format_mm,
			'orientation' => 'P', // 'P' για Portrait, 'L' για Landscape
			'default_font_size' => 0, // Προαιρετικό: Χρησιμοποιήστε μέγεθος γραμματοσειράς από το CSS
			'default_font' => 'dejavusans', // Βοηθάει να διατηρηθούν τα ελληνικά
			 // REMOVE ALL PDF MARGINS
			'margin_left'   => 5,
			'margin_right'  => 5,
			'margin_top'    => 5,
			'margin_bottom' => 5,
			'margin_header' => 5,
			'margin_footer' => 5,
		]);


		//var_dump($customer_data);exit;
		if($this->customer->getGroupId() == 4 ){
			
			$prefix = 'HB-';
			$sql = "
				SELECT
				tm.track_id_group,
				tm.customer_id_from,
				tm.metaforeas_id,
				(select distinct customer_id_to from oc_track_details  where customer_id_to = tm.mega_hub_id_to LIMIT 1) AS hub_customer_id_to,
				tm.mega_hub_id_name_selected AS mega_hub_id_name_selected,
				CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
				CONCAT( cto.firstname,' ', cto.lastname) AS customer_to_name,
				tm.date_added,
				tm.mega_voucher_sxolia,
				a.address_1,
				a.city,
				a.postcode
			FROM oc_track_master tm
			LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
			LEFT JOIN oc_customer cto ON cto.customer_id = (select distinct customer_id_to from oc_track_details WHERE track_id_group = '" . (int)$track_id_group . "' LIMIT 1)
			LEFT JOIN oc_address a ON a.customer_id = tm.mega_hub_id_to
			WHERE tm.track_id_group = '" . (int)$track_id_group . "'
			LIMIT 1";
			//echo $sql;exit;
			$customer_data= $this->db->query($sql)->row;
		}else{
		
			$prefix = 'TR-';
			$sql = "
				SELECT
				tm.track_id_group,
				tm.customer_id_from,
				tm.metaforeas_id,
				tm.mega_hub_id_to AS hub_customer_id_to,
				tm.mega_hub_id_name_selected AS mega_hub_id_name_selected,
				CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
				CONCAT(cto.firstname) AS customer_to_name,
				tm.date_added,
				tm.mega_voucher_sxolia,
				a.address_1,
				a.city,
				a.postcode
			FROM oc_track_master tm
			LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
			LEFT JOIN oc_customer cto ON cto.customer_id = tm.mega_hub_id_to
			LEFT JOIN oc_address a ON a.customer_id = tm.mega_hub_id_to
			WHERE tm.track_id_group = '" . (int)$track_id_group . "'
			LIMIT 1";
			
			$customer_data= $this->db->query($sql)->row;
		}
		$png	= 	DIR_MEGA_VOUCHERS.'barcode/'.$prefix . $track_id_group . '.png';
		$pdf 	=	DIR_MEGA_VOUCHERS.'pdf/'.$prefix . $track_id_group . '.pdf';
		
		$filename = $prefix.$track_id_group;
		$image_url = HTTP_SERVER . 'mega_vouchers/it_barcode.php?text=' . urlencode($filename);
		//echo $image_url;exit;
	   //@$rawImage = file_get_contents($image_url);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_URL, $image_url);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);  
		//windows fix for no SSL
		if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		}else{
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 3);   
		}
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		
		$rawImage = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		//var_dump($httpCode);
		//var_dump(substr($rawImage);
		if ($rawImage === false) {
			$error_msg = curl_error($ch);
			$error_no  = curl_errno($ch);
		}
		curl_close($ch);

		if($rawImage)
		{
		//echo DIR_SYSTEM.'dwrokartes/barcode/'.$filename.'.png';exit;
			//file_put_contents(DIR_SYSTEM.'dwrokartes/barcode/'.$filename.'.png',$rawImage);
			$file = fopen(DIR_MEGA_VOUCHERS.'barcode/'.$filename.'.png',"w");
			fwrite($file, $rawImage);
			//echo 'Barcode Saved';
		}
		else
		{
			echo "Error Occured ($error_no): $error_msg";
			exit;
		}
		if($this->customer->getGroupId() == 4 || $this->customer->getGroupId() == 5){
			
			$sql_detail = "SELECT td.*,td.track_id AS detail_mega_voucher,a.branch_id_to,
							a.branch_id_to_descr,a.ap_xwros_to_descr,a.ap_xwros_to
						FROM  oc_track_details td 
							LEFT JOIN oc_track_topshop_apostoles a ON (a.extrastring1 = td.barcode_scan OR  a.doctrn_id = td.barcode_scan )
						WHERE td.track_id_group = '" . $track_id_group . "'";
		}else{
			$sql_detail = "SELECT td.*,td.track_id AS detail_mega_voucher,a.branch_id_to,
							a.branch_id_to_descr,a.ap_xwros_to_descr,a.ap_xwros_to
						FROM  oc_track_details td 
							LEFT JOIN oc_track_topshop_apostoles a ON a.doctrn_id = td.barcode_scan 
						WHERE td.track_id_group = '" . $track_id_group . "'";
		}
				
		$results_details = $this->db->query($sql_detail)->rows;
		$details_count   = count($results_details);
		//var_dump('edw',$results_details);exit;
		
		$details = '<tr><td colspan="2">
			<table width="100%" border="0"><tr>';

			$col = 0;
			$i   = 0;

			$details .= '<td width="50%" valign="top"><table width="100%">';
			$counter=0;
			foreach ($results_details as $result_detail) {
				$counter++;
				// Every 25 rows → new column
				if ($i > 0 && $i % 25 == 0) {

					// Close previous column
					$details .= '</table></td>';

					$col++;

					// Start new column
					$details .= '<td width="50%" valign="top"><table width="100%">';
				}
				if ($result_detail['aberon_wms_id'])
				{
					$result_detail['barcode_scan'] = $result_detail['aberon_wms_id'] .'{'. $result_detail['barcode_scan'].'}';
				}
				$details .= '
					<tr>
						<td>' .
							$counter.') '.$result_detail['barcode_scan'] .
							' → ' .
							$result_detail['branch_id_to_descr'] .
							' [' . $result_detail['branch_id_to'] . '].'.$result_detail['ap_xwros_to_descr'] .'('.$result_detail['ap_xwros_to']. ')
						</td>
					</tr>
				';

				$i++;
			}

			// Close last column
			$details .= '</table></td></tr></table></td></tr>';
		//echo $details;exit;
		$customer_from_name 		= $customer_data['customer_from_name'] ?? '';
		$hub_customer_id_to 		= $customer_data['hub_customer_id_to'] ?? 0;
		$mega_hub_id_name_selected 		= $customer_data['mega_hub_id_name_selected'] ?? '';
		$customer_to_name 			= $customer_data['customer_to_name'] ?? '';
		$date_added 				= $customer_data['date_added'] ?? '';
		$mega_voucher_sxolia 		= $customer_data['mega_voucher_sxolia'] ?? '';
		$address_1 					= $customer_data['address_1'] ?? '';
		$city 						= $customer_data['city'] ?? '';
		$postcode 					= $customer_data['postcode'] ?? '';
		if ($hub_customer_id_to)
		{
			$title = 'MASTER VOUCHER ΚΑΤΑΣΤΗΜΑΤΟΣ'.' ('.$mega_hub_id_name_selected.')';
		}else{
			$title = 'MASTER VOUCHER HUB';
		}
		$html = '
			<html>
			<head>
			<title>'.$prefix . $track_id_group.'</title>
			<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
			<style>
				
				body {
					font-family: dejavusans;
					font-size:11px;
					margin: 0px;
					padding:0px;
				}

				table {
					width: 100%;
					border-collapse: collapse;
					margin-top: 5px;
				}
				td {
					
					vertical-align: top;
				}
				
				.barcode {
					text-align: center;
					margin: 5px 0;
				}
				
				
			</style>
			</head>
			<body>
			<table border="1">
				<tr>
				<td class="title"><strong>'.$title.'</strong><hr> 
				' . $date_added .'<hr> Σύνολο δελτίων: ' . $details_count . '</td>
				
					<td style="text-align:center"><img  style="margin-top:5px;" src="mega_vouchers/barcode/' . $filename . '.png" /></td>
				</tr>
				</table>
			<table border="1">
				<tr>
					<td >Από</td>
					<td>' . $customer_from_name . '</td>
				</tr>
				';
			if ($hub_customer_id_to)
			{
				$html .='<tr>
					<td >Προς</td>
					<td>' . $customer_to_name . ' [' . $hub_customer_id_to . ']</br>
					' . $address_1 . ', ' . $city . ', ' . $postcode . '</td>
				</tr>';
			}elseif (isset($results_details[0]['branch_id_to_descr'])){
				//var_dump($results_detail['branch_id_to_descr']);exit;
				$html .='<tr>
					<td >Προς</td>
					<td>'.$results_details[0]['branch_id_to_descr'].'</td>
					
				</tr>';
			
			}
			
			$html .=' 
				<tr>
					<td >Σχόλια</td>

					<td style="
						height: 70px;
						max-height: 70px;
					   
					">
						' . nl2br(htmlspecialchars($mega_voucher_sxolia)) . '
					</td>
				</tr>
			</table>

				<table border="1">
					' . $details . '
				</table>
				
			
			</body>
			</html>';
		// Γράψτε το HTML περιεχόμενο στο PDF
		$mpdf->WriteHTML($html);
		//var_dump($html);exit;
		// Έξοδος του PDF στον browser (Destination: 'I' = Inline)
		
		// Μπορείτε να το αλλάξετε σε 'D' για λήψη (Download), ή 'F' για αποθήκευση στον server
		//var_dump($this->request->get['pdf']);exit;
		//if ($this->request->get['pdf']==1)
		if ($pdf_preview==1)
		{
			$mpdf->Output($filename . '.pdf', 'I');
		}
		$file_path = DIR_MEGA_VOUCHERS . 'pdf/' . $filename . '.pdf';
		
		// Βεβαιωθείτε ότι ο φάκελος saved_pdfs υπάρχει και είναι εγγράψιμος
		if (!file_exists(DIR_MEGA_VOUCHERS . 'pdf/')) {
			mkdir(DIR_MEGA_VOUCHERS . 'pdf/', 0755, true);
		}

		// Έξοδος του PDF στον δίσκο (Destination: 'F' = File)
		$mpdf->Output($file_path, 'F');

		return array('file_path'=>$file_path,'filename'=>$filename . '.pdf');
				
	}
	
	function createVoucherPdfSuper($track_id_group,$pdf_preview=0) {
		
		require_once(DIR_SYSTEM . 'mpdf/vendor/autoload.php');

		// Δημιουργήστε ένα νέο instance της κλάσης mPDF
		// Χρησιμοποιώντας τις προεπιλεγμένες ρυθμίσεις, οι οποίες υποστηρίζουν UTF-8
		//$mpdf = new \Mpdf\Mpdf();
		
		// Οι διαστάσεις που θέλετε σε ίντσες (10cm x 16cm)
		$width_mm 	= 100; // 10 cm
		$height_mm 	= 160; // 16 cm

		$custom_format_mm = [$width_mm, $height_mm];

		// Καθορισμός του προσαρμοσμένου μεγέθους χαρτιού σε μορφή πίνακα [πλάτος, ύψος]
		// Η mPDF υποθέτει 'mm' by default, οπότε πρέπει να της πούμε ότι είναι ίντσες
		$custom_format = [$width_mm, $height_mm];
	
		// Δημιουργία του instance mPDF, περνώντας το format και τον προσανατολισμό ('P' για Portrait)
		$mpdf = new \Mpdf\Mpdf([
			'format' => $custom_format_mm,
			'orientation' => 'P', // 'P' για Portrait, 'L' για Landscape
			'default_font_size' => 0, // Προαιρετικό: Χρησιμοποιήστε μέγεθος γραμματοσειράς από το CSS
			'default_font' => 'dejavusans', // Βοηθάει να διατηρηθούν τα ελληνικά
			 // REMOVE ALL PDF MARGINS
			'margin_left'   => 5,
			'margin_right'  => 5,
			'margin_top'    => 5,
			'margin_bottom' => 5,
			'margin_header' => 5,
			'margin_footer' => 5,
		]);


		
			
		$prefix = 'SUPERHB-';
		$sql = "
			SELECT
			tm.track_id_group,
			tm.customer_id_from,
			tm.metaforeas_id,
			(select distinct customer_id_to from oc_track_details  where customer_id_to = tm.mega_hub_id_to LIMIT 1) AS hub_customer_id_to,
			tm.mega_hub_id_name_selected AS mega_hub_id_name_selected,
			CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
			CONCAT( cto.firstname,' ', cto.lastname) AS customer_to_name,
			tm.date_added,
			tm.mega_voucher_sxolia,
			a.address_1,
			a.city,
			a.postcode
		FROM oc_track_master tm
		LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
		LEFT JOIN oc_customer cto ON cto.customer_id = (select distinct customer_id_to from oc_track_details WHERE track_id_group = '" . (int)$track_id_group . "' LIMIT 1)
		LEFT JOIN oc_address a ON a.customer_id = tm.mega_hub_id_to
		WHERE tm.track_id_group = '" . (int)$track_id_group . "'
		LIMIT 1";
		//echo $sql;exit;
		$customer_data= $this->db->query($sql)->row;
	
		$png	= 	DIR_MEGA_VOUCHERS.'barcode/'.$prefix . $track_id_group . '.png';
		$pdf 	=	DIR_MEGA_VOUCHERS.'pdf/'.$prefix . $track_id_group . '.pdf';
		
		$filename = $prefix.$track_id_group;
		$image_url = HTTP_SERVER . 'mega_vouchers/it_barcode.php?text=' . urlencode($filename);
		//echo $image_url;exit;
	   //@$rawImage = file_get_contents($image_url);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_URL, $image_url);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);  
		//windows fix for no SSL
		if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		}else{
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 3);   
		}
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		
		$rawImage = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		//var_dump($httpCode);
		//var_dump(substr($rawImage);
		if ($rawImage === false) {
			$error_msg = curl_error($ch);
			$error_no  = curl_errno($ch);
		}
		curl_close($ch);

		if($rawImage)
		{
		//echo DIR_SYSTEM.'dwrokartes/barcode/'.$filename.'.png';exit;
			//file_put_contents(DIR_SYSTEM.'dwrokartes/barcode/'.$filename.'.png',$rawImage);
			$file = fopen(DIR_MEGA_VOUCHERS.'barcode/'.$filename.'.png',"w");
			fwrite($file, $rawImage);
			//echo 'Barcode Saved';
		}
		else
		{
			echo "Error Occured ($error_no): $error_msg";
			exit;
		}
		
		$sql_detail = "SELECT td.*,td.track_id AS detail_mega_voucher,a.branch_id_to,
						a.branch_id_to_descr,a.ap_xwros_to_descr,a.ap_xwros_to
					FROM  oc_track_details td 
						LEFT JOIN oc_track_topshop_apostoles a ON (a.extrastring1 = td.barcode_scan OR  a.doctrn_id = td.barcode_scan )
					WHERE td.track_id_group = '" . $track_id_group . "' AND td.packlist_of_pl1 is null GROUP BY td.barcode_scan";
	
		//	echo 	$sql_detail;exit;
		$results_details = $this->db->query($sql_detail)->rows;
		$details_count   = count($results_details);
		//var_dump('edw',$results_details);exit;
		
		$details = '<tr><td colspan="2">
			<table width="100%" border="0"><tr>';

			$col = 0;
			$i   = 0;

			$details .= '<td width="50%" valign="top"><table width="100%">';
			$counter=0;
			foreach ($results_details as $result_detail) {
				$counter++;
				// Every 25 rows → new column
				if ($i > 0 && $i % 25 == 0) {

					// Close previous column
					$details .= '</table></td>';

					$col++;

					// Start new column
					$details .= '<td width="50%" valign="top"><table width="100%">';
				}
				if ($result_detail['aberon_wms_id'])
				{
					$result_detail['barcode_scan'] = $result_detail['aberon_wms_id'] .'{'. $result_detail['barcode_scan'].'}';	
					#GIA SUPER HB
					/*if (strpos($result_detail['voucher_courier'], 'SUPERHB-') !== false )
					{
						$result_detail['barcode_scan'] = $result_detail['aberon_wms_id'] .'{'. $result_detail['barcode_scan'].'}';
					}else{
						$result_detail['barcode_scan'] = $result_detail['aberon_wms_id'] .'{'. $result_detail['barcode_scan'].'}';	
					}*/
					
				}
				$details .= '
					<tr>
						<td>' .
							$counter.') '.$result_detail['barcode_scan'] .
							' → ' .
							$result_detail['branch_id_to_descr'] .
							' [' . $result_detail['branch_id_to'] . '].'.$result_detail['ap_xwros_to_descr'] .'('.$result_detail['ap_xwros_to']. ')
						</td>
					</tr>
				';

				$i++;
			}

			// Close last column
			$details .= '</table></td></tr></table></td></tr>';
		//echo $details;exit;
		$customer_from_name 		= $customer_data['customer_from_name'] ?? '';
		$hub_customer_id_to 		= $customer_data['hub_customer_id_to'] ?? 0;
		$mega_hub_id_name_selected 		= $customer_data['mega_hub_id_name_selected'] ?? '';
		$customer_to_name 			= $customer_data['customer_to_name'] ?? '';
		$date_added 				= $customer_data['date_added'] ?? '';
		$mega_voucher_sxolia 		= $customer_data['mega_voucher_sxolia'] ?? '';
		$address_1 					= $customer_data['address_1'] ?? '';
		$city 						= $customer_data['city'] ?? '';
		$postcode 					= $customer_data['postcode'] ?? '';
		if ($hub_customer_id_to)
		{
			$title = 'SUPER MASTER VOUCHER ΠΡΟΣ '.$customer_to_name;
		}else{
			$title = 'SUPER MASTER VOUCHER HUB';
		}
		$html = '
			<html>
			<head>
			<title>'.$prefix . $track_id_group.'</title>
			<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
			<style>
				
				body {
					font-family: dejavusans;
					font-size:11px;
					margin: 0px;
					padding:0px;
				}

				table {
					width: 100%;
					border-collapse: collapse;
					margin-top: 5px;
				}
				td {
					
					vertical-align: top;
				}
				
				.barcode {
					text-align: center;
					margin: 5px 0;
				}
				
				
			</style>
			</head>
			<body>
			<table border="1">
				<tr>
				<td class="title"><strong>'.$title.'</strong><hr> 
				' . $date_added .'<hr> Σύνολο δελτίων: ' . $details_count . '</td>
				
					<td style="text-align:center"><img  style="margin-top:5px;" src="mega_vouchers/barcode/' . $filename . '.png" /></td>
				</tr>
				</table>
			<table border="1">
				<tr>
					<td >Από</td>
					<td>' . $customer_from_name . '</td>
				</tr>
				';
			if ($hub_customer_id_to)
			{
				$html .='<tr>
					<td >Προς</td>
					<td>' . $customer_to_name . ' [' . $hub_customer_id_to . ']</br>
					' . $address_1 . ', ' . $city . ', ' . $postcode . '</td>
				</tr>';
			}elseif (isset($results_details[0]['branch_id_to_descr'])){
				//var_dump($results_details['branch_id_to_descr'][0]);exit;
				$html .='<tr>
					<td >Προς</td>
					<td>'.$results_details[0]['branch_id_to_descr'].'</td>
					
				</tr>';
			
			}
			
			$html .=' 
				<tr>
					<td >Σχόλια</td>

					<td style="
						height: 70px;
						max-height: 70px;
					   
					">
						' . nl2br(htmlspecialchars($mega_voucher_sxolia)) . '
					</td>
				</tr>
			</table>

				<table border="1">
					' . $details . '
				</table>
				
			
			</body>
			</html>';
		// Γράψτε το HTML περιεχόμενο στο PDF
		$mpdf->WriteHTML($html);
		//var_dump($html);exit;
		// Έξοδος του PDF στον browser (Destination: 'I' = Inline)
		
		// Μπορείτε να το αλλάξετε σε 'D' για λήψη (Download), ή 'F' για αποθήκευση στον server
		//var_dump($this->request->get['pdf']);exit;
		//if ($this->request->get['pdf']==1)
		if ($pdf_preview==1)
		{
			$mpdf->Output($filename . '.pdf', 'I');
		}
		$file_path = DIR_MEGA_VOUCHERS . 'pdf/' . $filename . '.pdf';
		
		// Βεβαιωθείτε ότι ο φάκελος saved_pdfs υπάρχει και είναι εγγράψιμος
		if (!file_exists(DIR_MEGA_VOUCHERS . 'pdf/')) {
			mkdir(DIR_MEGA_VOUCHERS . 'pdf/', 0755, true);
		}

		// Έξοδος του PDF στον δίσκο (Destination: 'F' = File)
		$mpdf->Output($file_path, 'F');

		return array('file_path'=>$file_path,'filename'=>$filename . '.pdf');
				
	}
	
	public function mega_voucher_print() {
		if (isset($this->request->get['track_id_group']) && !empty($this->request->get['track_id_group']))
		{
			if (isset($this->request->get['pdf']))
			{
				$this->createVoucherPdf($this->request->get['track_id_group'],1);
			}else{
				$this->createVoucherPdf($this->request->get['track_id_group'],0);
				$this->response->redirect($this->url->link('tracking/trackingsa/deltio','track_id_group='.$this->request->get['track_id_group'].'&pdf=1',true));
			}
		}
	}
	
	public function super_mega_voucher_print() {
		if (isset($this->request->get['track_id_group']) && !empty($this->request->get['track_id_group']))
		{
			if (isset($this->request->get['pdf']))
			{
				$this->createVoucherPdfSuper($this->request->get['track_id_group'],1);
			}else{
				$this->createVoucherPdfSuper($this->request->get['track_id_group'],0);
				$this->response->redirect($this->url->link('tracking/trackingsa/deltio','track_id_group='.$this->request->get['track_id_group'].'&pdf=1',true));
			}
		}
	}

	
	private function validate_mega_master() {

		if (!isset($this->request->post['hub_id_to']) || empty($this->request->post['hub_id_to']))
		{
			$this->error['warning'] = 'Δεν έχετε συμπληρώσει τον προορισμό του mega voucher';
		}
		//var_dump($this->error);exit;
		return !$this->error;
	}

}
