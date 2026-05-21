<?php
class ControllerTrackingTrackingsa extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('tracking/trackingsa');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('tracking/trackingsa');

		$this->getList();
	}


	public function delete() {
		$this->load->language('tracking/trackingsa');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->session->data['success'] = $this->language->get('text_success');

		$url = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}

		if (isset($this->request->get['filter_customer_id_to'])) {
			$url .= '&filter_customer_id_to=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_to'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_order_status'])) {
			$url .= '&filter_order_status=' . $this->request->get['filter_order_status'];
		}
	
		if (isset($this->request->get['filter_track_status_id'])) {
			$url .= '&filter_track_status_id=' . $this->request->get['filter_track_status_id'];
		}
			
		if (isset($this->request->get['filter_total'])) {
			$url .= '&filter_total=' . $this->request->get['filter_total'];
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

		$this->response->redirect($this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . $url, true));
	}
			
	protected function getList() {
		
		$data['column_track_id_group'] 			= $this->language->get('column_track_id_group');
		$data['column_track_group_status_id'] 	= $this->language->get('column_track_group_status_id');
		$data['column_customer_id_to'] 		= $this->language->get('column_customer_id_to');
		$data['column_metaforeas_id'] 			= $this->language->get('column_metaforeas_id');
		$data['column_sxolia'] 					= $this->language->get('column_sxolia');
		$data['column_digital_signature'] 		= $this->language->get('column_digital_signature');
		$data['column_ip_address'] 				= $this->language->get('column_ip_address');
		$data['column_state'] 					= $this->language->get('column_state');
		$data['column_date_added'] 				= $this->language->get('column_date_added');
		$data['column_date_modified'] 			= $this->language->get('column_date_modified');
		$data['column_action'] 					= $this->language->get('column_action');
		$data['entry_track_id_group'] 			= $this->language->get('entry_track_id_group');
		$data['entry_track_group_status_id'] 	= $this->language->get('entry_track_group_status_id');
		$data['entry_customer_id_to'] 		= $this->language->get('entry_customer_id_to');
		$data['entry_customer_id_to'] 			= $this->language->get('entry_customer_id_to');
		$data['entry_metaforeas_id'] 			= $this->language->get('entry_metaforeas_id');
		$data['entry_date_added'] 				= $this->language->get('entry_date_added');
		$data['entry_date_modified'] 			= $this->language->get('entry_date_modified');
		$data['text_master_statuses'] 	=	$this->language->get('text_master_statuses');
		$data['text_state'] 			=	$this->language->get('text_state');


		if (isset($this->request->get['filter_track_id'])) {
			$filter_track_id = $this->request->get['filter_track_id'];
		} else {
			$filter_track_id = '';
		}
		
		if (isset($this->request->get['filter_customer_id_to'])) {
			$filter_customer_id_to = $this->request->get['filter_customer_id_to'];
		} else {
			$filter_customer_id_to = '';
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
		
		if (isset($this->request->get['filter_topshop_doctrn_id'])) {
			$filter_topshop_doctrn_id = $this->request->get['filter_topshop_doctrn_id'];
		} else {
			$filter_topshop_doctrn_id = '';
		}

		if (isset($this->request->get['filter_date_added'])) {
			$filter_date_added = $this->request->get['filter_date_added'];
		} else {
			$filter_date_added = '';
		}

		if (isset($this->request->get['filter_date_modified'])) {
			$filter_date_modified = $this->request->get['filter_date_modified'];
		} else {
			$filter_date_modified = '';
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

		$url = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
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
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		
		//$data['add'] = $this->url->link('tracking/trackings_form', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = str_replace('&amp;', '&', $this->url->link('tracking/trackingsa/delete', 'user_token=' . $this->session->data['user_token'] . $url, true));

		$data['trackings'] = array();

		$filter_data = array(
			'filter_track_id'        	=> $filter_track_id,
			'filter_customer_id_to'	    => $filter_customer_id_to,
			'filter_metaforeas_id'	     	=> $filter_metaforeas_id,
			'filter_track_status_id' 	=> $filter_track_status_id,
			'filter_topshop_doctrn_id' 				=> $filter_topshop_doctrn_id,
			'filter_date_added'      		=> $filter_date_added,
			'filter_date_modified'   		=> $filter_date_modified,
			'sort'                   		=> $sort,
			'order'                  		=> $order,
			'start'                  		=> ($page - 1) * $this->config->get('config_limit_admin'),
			'limit'                  		=> $this->config->get('config_limit_admin')
		);

		$tracking_total = $this->model_tracking_trackingsa->getTotalTrackingDetails($filter_data);

		$results = $this->model_tracking_trackingsa->getTrackingDetails($filter_data);
		//var_dump($results);exit;
		foreach ($results as $result) {
			$data['trackings'][] = array(
				'track_id'      		=> $result['track_id'],
				'track_id_group'    	=> $result['track_id_group'],
				'track_status_id' 		=> $result['track_status_id'],
				'track_status_name' 	=> $result['track_status_name'],
				'customer_to'    		=> $result['customer_to'],
				'barcode_scan'    		=> $result['barcode_scan'],
				'no_api'    			=> $result['no_api'],
				'customer_id_to'    	=> $result['customer_id_to'],
				'topshop_doctrn_id' 	=> $result['topshop_doctrn_id'],
				'voucher_courier'   	=> $result['voucher_courier'],
				'date_added'    		=> date($this->language->get('datetime_format'), strtotime($result['date_added'])),				
				'track_id_group_link'   => $this->url->link('tracking/trackings/info', 'user_token=' . $this->session->data['user_token'] . '&track_id_group=' . $result['track_id_group'] . $url, true),
				'view'          		=> $this->url->link('tracking/trackingsa/info', 'user_token=' . $this->session->data['user_token'] . '&track_id=' . $result['track_id'] . $url, true),
				
			);
		}

		$data['user_token'] = $this->session->data['user_token'];

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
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

		$url = '';


		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}

		if (isset($this->request->get['filter_customer_from'])) {
			$url .= '&filter_customer_from=' . urlencode(html_entity_decode($this->request->get['filter_customer_from'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_track_status_id'])) {
			$url .= '&filter_track_status_id=' . $this->request->get['filter_track_status_id'];
		}
	

		if (isset($this->request->get['filter_date_added'])) {
			$url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
		}

	

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&order=ASC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}


		

		$data['sort_track_id'] = $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . '&sort=td.track_id' . $url, true);
		$data['sort_track_status_id'] = $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . '&sort=td.track_status_id' . $url, true);
		$data['sort_customer_id_to'] = $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . '&sort=td.customer_id_to' . $url, true);
		$data['sort_topshop_doctrn_id'] = $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . '&sort=td.topshop_doctrn_id' . $url, true);
		$data['sort_date_added'] = $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . '&sort=tm.date_added' . $url, true);
		
		
		$url = '';

		if (isset($this->request->get['filter_track_id'])) {
			$url .= '&filter_track_id=' . $this->request->get['filter_track_id'];
		}

		if (isset($this->request->get['filter_customer_id_to'])) {
			$url .= '&filter_customer_id_to=' . urlencode(html_entity_decode($this->request->get['filter_customer_id_to'], ENT_QUOTES, 'UTF-8'));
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
		
		

		$pagination = new Pagination();
		$pagination->total = $tracking_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($tracking_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($tracking_total - $this->config->get('config_limit_admin'))) ? $tracking_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $tracking_total, ceil($tracking_total / $this->config->get('config_limit_admin')));

		$data['filter_track_id'] 			= $filter_track_id;
		$data['filter_customer_id_to'] 		= $filter_customer_id_to;
		
		$data['filter_topshop_doctrn_id'] 				= $filter_topshop_doctrn_id;
		$data['filter_track_status_id'] 	= $filter_track_status_id;
	
		$data['filter_date_added'] 				= $filter_date_added;
		$data['filter_date_modified'] 			= $filter_date_modified;

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['track_detail_statuses'] = $this->model_tracking_trackingsa->getTrackDetailsStatuses();
		
	

		$data['header'] 	= $this->load->controller('common/header');
		$data['column_left']= $this->load->controller('common/column_left');
		$data['footer'] 	= $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('tracking/trackingsa_list', $data));
	}
		
	
	public function info() {
		$this->load->model('tracking/trackingsa');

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
				'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
			);

			$data['breadcrumbs'][] = array(
				'text' => $this->language->get('heading_title'),
				'href' => $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . $url, true)
			);

		
			$data['cancel'] = $this->url->link('tracking/trackingsa', 'user_token=' . $this->session->data['user_token'] . $url, true);

			$data['user_token'] = $this->session->data['user_token'];
			$data['track_id'] = (int)$this->request->get['track_id'];
			$data['track_id_group'] = $tracking_detail_info['track_id_group'];
			$data['track_status_id'] = $tracking_detail_info['track_status_id'];
			$data['track_status_name'] = $tracking_detail_info['track_status_name'];
			$data['customer_id_to'] = $tracking_detail_info['customer_id_to'];
			$data['customer_to'] = $tracking_detail_info['customer_to'];		
			$data['topshop_doctrn_id'] = $tracking_detail_info['topshop_doctrn_id'];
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
	
	protected function validate() {
		if (!$this->user->hasPermission('modify', 'tracking/trackingsa')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
	
	public function createInvoiceNo() {
		$this->load->language('tracking/trackingsa');

		$json = array();

		if (!$this->user->hasPermission('modify', 'tracking/trackingsa')) {
			$json['error'] = $this->language->get('error_permission');
		} elseif (isset($this->request->get['track_id_group'])) {
			if (isset($this->request->get['track_id_group'])) {
				$order_id = $this->request->get['track_id_group'];
			} else {
				$order_id = 0;
			}

			$this->load->model('tracking/trackingsa');

			$invoice_no = $this->model_sale_order->createInvoiceNo($order_id);

			if ($invoice_no) {
				$json['invoice_no'] = $invoice_no;
			} else {
				$json['error'] = $this->language->get('error_action');
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function addReward() {
		$this->load->language('tracking/trackingsa');

		$json = array();

		if (!$this->user->hasPermission('modify', 'tracking/trackingsa')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			if (isset($this->request->get['track_id_group'])) {
				$order_id = $this->request->get['track_id_group'];
			} else {
				$order_id = 0;
			}

			$this->load->model('tracking/trackingsa');

			$tracking_detail_info = $this->model_sale_order->getOrder($order_id);

			if ($tracking_detail_info && $tracking_detail_info['customer_id'] && ($tracking_detail_info['reward'] > 0)) {
				$this->load->model('customer/customer');

				$reward_total = $this->model_customer_customer->getTotalCustomerRewardsByOrderId($order_id);

				if (!$reward_total) {
					$this->model_customer_customer->addReward($tracking_detail_info['customer_id'], $this->language->get('text_track_id_group') . ' #' . $order_id, $tracking_detail_info['reward'], $order_id);
				}
			}

			$json['success'] = $this->language->get('text_reward_added');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function removeReward() {
		$this->load->language('tracking/trackingsa');

		$json = array();

		if (!$this->user->hasPermission('modify', 'tracking/trackingsa')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			if (isset($this->request->get['track_id_group'])) {
				$order_id = $this->request->get['track_id_group'];
			} else {
				$order_id = 0;
			}

			$this->load->model('tracking/trackingsa');

			$tracking_detail_info = $this->model_sale_order->getOrder($order_id);

			if ($tracking_detail_info) {
				$this->load->model('customer/customer');

				$this->model_customer_customer->deleteReward($order_id);
			}

			$json['success'] = $this->language->get('text_reward_removed');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function addCommission() {
		$this->load->language('tracking/trackingsa');

		$json = array();

		if (!$this->user->hasPermission('modify', 'tracking/trackingsa')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			if (isset($this->request->get['track_id_group'])) {
				$order_id = $this->request->get['track_id_group'];
			} else {
				$order_id = 0;
			}

			$this->load->model('tracking/trackingsa');

			$tracking_detail_info = $this->model_sale_order->getOrder($order_id);

			if ($tracking_detail_info) {
				$this->load->model('customer/customer');

				$affiliate_total = $this->model_customer_customer->getTotalTransactionsByOrderId($order_id);

				if (!$affiliate_total) {
					$this->model_customer_customer->addTransaction($tracking_detail_info['affiliate_id'], $this->language->get('text_track_id_group') . ' #' . $order_id, $tracking_detail_info['commission'], $order_id);
				}
			}

			$json['success'] = $this->language->get('text_commission_added');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function removeCommission() {
		$this->load->language('tracking/trackingsa');

		$json = array();

		if (!$this->user->hasPermission('modify', 'tracking/trackingsa')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			if (isset($this->request->get['track_id_group'])) {
				$order_id = $this->request->get['track_id_group'];
			} else {
				$order_id = 0;
			}

			$this->load->model('tracking/trackingsa');

			$tracking_detail_info = $this->model_sale_order->getOrder($order_id);

			if ($tracking_detail_info) {
				$this->load->model('customer/customer');

				$this->model_customer_customer->deleteTransactionByOrderId($order_id);
			}

			$json['success'] = $this->language->get('text_commission_removed');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function history() {
		$this->load->language('tracking/trackingsa');

		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$data['histories'] = array();

		$this->load->model('tracking/trackingsa');

		$results = $this->model_sale_order->getOrderHistories($this->request->get['track_id_group'], ($page - 1) * 10, 10);

		foreach ($results as $result) {
			$data['histories'][] = array(
				'notify'     => $result['notify'] ? $this->language->get('text_yes') : $this->language->get('text_no'),
				'status'     => $result['status'],
				'comment'    => nl2br($result['comment']),
				'date_added' => date($this->language->get('date_format_short'), strtotime($result['date_added']))
			);
		}

		$history_total = $this->model_sale_order->getTotalOrderHistories($this->request->get['track_id_group']);

		$pagination = new Pagination();
		$pagination->total = $history_total;
		$pagination->page = $page;
		$pagination->limit = 10;
		$pagination->url = $this->url->link('tracking/trackingsa/history', 'user_token=' . $this->session->data['user_token'] . '&order_id=' . $this->request->get['track_id_group'] . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($history_total) ? (($page - 1) * 10) + 1 : 0, ((($page - 1) * 10) > ($history_total - 10)) ? $history_total : ((($page - 1) * 10) + 10), $history_total, ceil($history_total / 10));

		$this->response->setOutput($this->load->view('tracking/trackings_history', $data));
	}

	public function invoice() {
		$this->load->language('tracking/trackingsa');

		$data['title'] = $this->language->get('text_invoice');

		if ($this->request->server['HTTPS']) {
			$data['base'] = HTTPS_SERVER;
		} else {
			$data['base'] = HTTP_SERVER;
		}

		$data['direction'] = $this->language->get('direction');
		
		$data['lang'] = $this->language->get('code');

		$this->load->model('tracking/trackingsa');

		$this->load->model('setting/setting');

		$data['orders'] = array();

		$orders = array();

		if (isset($this->request->post['selected'])) {
			$orders = $this->request->post['selected'];
		} elseif (isset($this->request->get['track_id_group'])) {
			$orders[] = $this->request->get['track_id_group'];
		}

		foreach ($orders as $order_id) {
			$tracking_detail_info = $this->model_sale_order->getOrder($order_id);
			
			$data['text_order'] = sprintf($this->language->get('text_order'), $order_id);
			
			if ($tracking_detail_info) {
				$store_info = $this->model_setting_setting->getSetting('config', $tracking_detail_info['store_id']);

				if ($store_info) {
					$store_address = $store_info['config_address'];
					$store_email = $store_info['config_email'];
					$store_telephone = $store_info['config_telephone'];
					$store_fax = $store_info['config_fax'];
				} else {
					$store_address = $this->config->get('config_address');
					$store_email = $this->config->get('config_email');
					$store_telephone = $this->config->get('config_telephone');
					$store_fax = $this->config->get('config_fax');
				}

				if ($tracking_detail_info['invoice_no']) {
					$invoice_no = $tracking_detail_info['invoice_prefix'] . $tracking_detail_info['invoice_no'];
				} else {
					$invoice_no = '';
				}

				if ($tracking_detail_info['payment_address_format']) {
					$format = $tracking_detail_info['payment_address_format'];
				} else {
					$format = '{firstname} {lastname}' . "\n" . '{company}' . "\n" . '{address_1}' . "\n" . '{address_2}' . "\n" . '{city} {postcode}' . "\n" . '{zone}' . "\n" . '{country}';
				}

				$find = array(
					'{firstname}',
					'{lastname}',
					'{company}',
					'{address_1}',
					'{address_2}',
					'{city}',
					'{postcode}',
					'{zone}',
					'{zone_code}',
					'{country}'
				);

				$replace = array(
					'firstname' => $tracking_detail_info['payment_firstname'],
					'lastname'  => $tracking_detail_info['payment_lastname'],
					'company'   => $tracking_detail_info['payment_company'],
					'address_1' => $tracking_detail_info['payment_address_1'],
					'address_2' => $tracking_detail_info['payment_address_2'],
					'city'      => $tracking_detail_info['payment_city'],
					'postcode'  => $tracking_detail_info['payment_postcode'],
					'zone'      => $tracking_detail_info['payment_zone'],
					'zone_code' => $tracking_detail_info['payment_zone_code'],
					'country'   => $tracking_detail_info['payment_country']
				);

				$payment_address = str_replace(array("\r\n", "\r", "\n"), '<br />', preg_replace(array("/\s\s+/", "/\r\r+/", "/\n\n+/"), '<br />', trim(str_replace($find, $replace, $format))));

				if ($tracking_detail_info['shipping_address_format']) {
					$format = $tracking_detail_info['shipping_address_format'];
				} else {
					$format = '{firstname} {lastname}' . "\n" . '{company}' . "\n" . '{address_1}' . "\n" . '{address_2}' . "\n" . '{city} {postcode}' . "\n" . '{zone}' . "\n" . '{country}';
				}

				$find = array(
					'{firstname}',
					'{lastname}',
					'{company}',
					'{address_1}',
					'{address_2}',
					'{city}',
					'{postcode}',
					'{zone}',
					'{zone_code}',
					'{country}'
				);

				$replace = array(
					'firstname' => $tracking_detail_info['shipping_firstname'],
					'lastname'  => $tracking_detail_info['shipping_lastname'],
					'company'   => $tracking_detail_info['shipping_company'],
					'address_1' => $tracking_detail_info['shipping_address_1'],
					'address_2' => $tracking_detail_info['shipping_address_2'],
					'city'      => $tracking_detail_info['shipping_city'],
					'postcode'  => $tracking_detail_info['shipping_postcode'],
					'zone'      => $tracking_detail_info['shipping_zone'],
					'zone_code' => $tracking_detail_info['shipping_zone_code'],
					'country'   => $tracking_detail_info['shipping_country']
				);

				$shipping_address = str_replace(array("\r\n", "\r", "\n"), '<br />', preg_replace(array("/\s\s+/", "/\r\r+/", "/\n\n+/"), '<br />', trim(str_replace($find, $replace, $format))));

				$this->load->model('tool/upload');

				$product_data = array();

				$products = $this->model_sale_order->getOrderProducts($order_id);

				foreach ($products as $product) {
					$option_data = array();

					$options = $this->model_sale_order->getOrderOptions($order_id, $product['order_product_id']);

					foreach ($options as $option) {
						if ($option['type'] != 'file') {
							$value = $option['value'];
						} else {
							$upload_info = $this->model_tool_upload->getUploadByCode($option['value']);

							if ($upload_info) {
								$value = $upload_info['name'];
							} else {
								$value = '';
							}
						}

						$option_data[] = array(
							'name'  => $option['name'],
							'value' => $value
						);
					}

					$product_data[] = array(
						'name'     => $product['name'],
						'model'    => $product['model'],
						'option'   => $option_data,
						'quantity' => $product['quantity'],
						'image'    => $product['image'],
						'price'    => $this->currency->format($product['price'] + ($this->config->get('config_tax') ? $product['tax'] : 0), $tracking_detail_info['currency_code'], $tracking_detail_info['currency_value']),
						'total'    => $this->currency->format($product['total'] + ($this->config->get('config_tax') ? ($product['tax'] * $product['quantity']) : 0), $tracking_detail_info['currency_code'], $tracking_detail_info['currency_value'])
					);
				}

				$voucher_data = array();

				$vouchers = $this->model_sale_order->getOrderVouchers($order_id);

				foreach ($vouchers as $voucher) {
					$voucher_data[] = array(
						'description' => $voucher['description'],
						'amount'      => $this->currency->format($voucher['amount'], $tracking_detail_info['currency_code'], $tracking_detail_info['currency_value'])
					);
				}

				$total_data = array();

				$totals = $this->model_sale_order->getOrderTotals($order_id);

				foreach ($totals as $total) {
					$total_data[] = array(
						'title' => $total['title'],
						'text'  => $this->currency->format($total['value'], $tracking_detail_info['currency_code'], $tracking_detail_info['currency_value'])
					);
				}

				$data['orders'][] = array(
					'track_id_group'	       => $order_id,
					'invoice_no'       => $invoice_no,
					'date_added'       => date($this->language->get('date_format_short'), strtotime($tracking_detail_info['date_added'])),
					'store_name'       => $tracking_detail_info['store_name'],
					'store_url'        => rtrim($tracking_detail_info['store_url'], '/'),
					'store_address'    => nl2br($store_address),
					'store_email'      => $store_email,
					'store_telephone'  => $store_telephone,
					'store_fax'        => $store_fax,
					'email'            => $tracking_detail_info['email'],
					'telephone'        => $tracking_detail_info['telephone'],
					'shipping_address' => $shipping_address,
					'shipping_method'  => $tracking_detail_info['shipping_method'],
					'payment_address'  => $payment_address,
					'payment_method'   => $tracking_detail_info['payment_method'],
					'product'          => $product_data,
					'voucher'          => $voucher_data,
					'total'            => $total_data,
					'comment'          => nl2br($tracking_detail_info['comment'])
				);
			}
		}

		$this->response->setOutput($this->load->view('tracking/trackings_invoice', $data));
	}

	
}
