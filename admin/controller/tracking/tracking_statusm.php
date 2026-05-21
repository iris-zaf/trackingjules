<?php
class ControllerTrackingTrackingStatusM extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('tracking/tracking_statusm');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('tracking/tracking_statusm');

		$this->getList();
	}

	public function add() {
		$this->load->language('tracking/tracking_statusm');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('tracking/tracking_statusm');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_tracking_tracking_statusm->addOrderStatus($this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$url = '';

			if (isset($this->request->get['sort'])) {
				$url .= '&sort=' . $this->request->get['sort'];
			}

			if (isset($this->request->get['order'])) {
				$url .= '&order=' . $this->request->get['order'];
			}

			if (isset($this->request->get['page'])) {
				$url .= '&page=' . $this->request->get['page'];
			}

			$this->response->redirect($this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('tracking/tracking_statusm');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('tracking/tracking_statusm');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			 $this->model_tracking_tracking_statusm->editOrderStatus($this->request->get['track_group_status_id'], $this->request->post);
			$this->session->data['success'] = $this->language->get('text_success');

			$url = '';

			if (isset($this->request->get['sort'])) {
				$url .= '&sort=' . $this->request->get['sort'];
			}

			if (isset($this->request->get['order'])) {
				$url .= '&order=' . $this->request->get['order'];
			}

			if (isset($this->request->get['page'])) {
				$url .= '&page=' . $this->request->get['page'];
			}

			$this->response->redirect($this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('tracking/tracking_statusm');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('tracking/tracking_statusm');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $track_group_status_id) {
				$this->model_tracking_tracking_statusm->deleteOrderStatus($track_group_status_id);
			}

			$this->session->data['success'] = $this->language->get('text_success');

			$url = '';

			if (isset($this->request->get['sort'])) {
				$url .= '&sort=' . $this->request->get['sort'];
			}

			if (isset($this->request->get['order'])) {
				$url .= '&order=' . $this->request->get['order'];
			}

			if (isset($this->request->get['page'])) {
				$url .= '&page=' . $this->request->get['page'];
			}

			$this->response->redirect($this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'name';
		}

		if (isset($this->request->get['order'])) {
			$order = $this->request->get['order'];
		} else {
			$order = 'ASC';
		}

		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$url = '';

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
			'href' => $this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('tracking/tracking_statusm/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('tracking/tracking_statusm/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['order_statuses'] = array();

		$filter_data = array(
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$order_status_total = $this->model_tracking_tracking_statusm->getTotalOrderStatuses();
		$results = $this->model_tracking_tracking_statusm->getOrderStatuses($filter_data);
		foreach ($results as $result) {
			$data['order_statuses'][] = array(
				'track_group_status_id'				=> $result['track_group_status_id'],
				'track_group_status_name' 			=> $result['track_group_status_name'],
				'track_group_status_id_previous' 	=> $result['track_group_status_id_previous'],
				'sort_order' 						=> $result['sort_order'],
				'edit'            					=> $this->url->link('tracking/tracking_statusm/edit', 'user_token=' . $this->session->data['user_token'] . '&track_group_status_id=' . $result['track_group_status_id'] . $url, true)
			);
		}
		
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

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&order=ASC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_track_group_status_id'] = $this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . '&sort=track_group_status_id' . $url, true);
		$data['sort_track_group_status_name'] = $this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . '&sort=track_group_status_name' . $url, true);
		$data['sort_track_group_status_id_previous'] = $this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . '&sort=track_group_status_id_previous' . $url, true);
		$data['sort_order'] = $this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . '&sort=sort_order' . $url, true);
		
		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $order_status_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($order_status_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($order_status_total - $this->config->get('config_limit_admin'))) ? $order_status_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $order_status_total, ceil($order_status_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('tracking/tracking_statusm_list', $data));
	}

	protected function getForm() {
		$data['text_form'] = !isset($this->request->get['track_group_status_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['name'])) {
			$data['error_name'] = $this->error['name'];
		} else {
			$data['error_name'] = array();
		}

		$url = '';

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
			'href' => $this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['track_group_status_id'])) {
			$data['action'] = $this->url->link('tracking/tracking_statusm/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('tracking/tracking_statusm/edit', 'user_token=' . $this->session->data['user_token'] . '&track_group_status_id=' . $this->request->get['track_group_status_id'] . $url, true);
		}

		$data['cancel'] = $this->url->link('tracking/tracking_statusm', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$this->load->model('localisation/language');
		$data['languages'] = $this->model_localisation_language->getLanguages();

		if (isset($this->request->post['order_status'])) {
			$data['order_status'] = $this->request->post['order_status'];
		} elseif (isset($this->request->get['track_group_status_id'])) {
			$data['order_status'] = $this->model_tracking_tracking_statusm->getOrderStatus((int)$this->request->get['track_group_status_id']);
			
		} else {
			$data['order_status'] = array();
		}
		
		if (isset($this->request->post['order_status']['track_group_status_id_previous'])) {
			$data['tracking_group_status_id'] =
				(int)$this->request->post['order_status']['track_group_status_id_previous'];
		} else {
			$data['tracking_group_status_id'] =
				(int)($data['order_status']['track_group_status_id_previous'] ?? 0);
		}
		
		$data['is_edit'] = isset($this->request->get['track_group_status_id']);

		if (!isset($data['order_status']) ) {
			$data['order_status'] = array(
				'track_group_status_id' => '',
				'track_group_status_id_previous' => '',
				'track_group_status_name' => '',
				'sort_order' => ''
			);
		}
		$results = $this->model_tracking_tracking_statusm->getOrderStatuses();

		foreach ($results as $result) {
			$data['order_statuses'][] = array(
				'track_group_status_id'				=> $result['track_group_status_id'],
				'track_group_status_name' 			=> $result['track_group_status_name'],
				'track_group_status_id_previous' 	=> $result['track_group_status_id_previous'],
				'edit'            					=> $this->url->link('tracking/tracking_statusm/edit', 'user_token=' . $this->session->data['user_token'] . '&track_group_status_id=' . $result['track_group_status_id'] . $url, true)
			);
		}
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('tracking/tracking_statusm_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'tracking/tracking_statusm')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'tracking/tracking_statusm')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}
