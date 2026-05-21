<?php
class ControllerCommonDashboard extends Controller {
	public function index() {
		$this->load->language('common/dashboard');

		$this->document->setTitle($this->language->get('heading_title'));
		$this->load->model('tracking/dashboard'); 
		$data['user_token'] = $this->session->data['user_token'];

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		// Check install directory exists
		if (is_dir(DIR_CATALOG . '../install')) {
			$data['error_install'] = $this->language->get('error_install');
		} else {
			$data['error_install'] = '';
		}

		// Masters
		$masters  = $this->model_tracking_dashboard->getTotalTrackingMasters();
		$data['masters'] = array();
		foreach ($masters as $row) {
			$data['masters'][] = [
				'label' => $row['track_group_status_name'],
				'value' => $row['total_master']
			];
		}

		// Details
		$details = $this->model_tracking_dashboard->getTrackingDetails();
		$data['details'] = array();
		foreach ($details as $row) {
			$data['details'][] = [
				'label' => $row['track_status_name'],
				'value' => $row['total_details']
			];
		}
		
		$latestRows = $this->model_tracking_dashboard->getLatestTrackGroups(10);

		$data['latest'] = array();
		foreach ($latestRows as $row) {
			$data['latest'][] = [
				'track_id_group'          => $row['track_id_group'],
				'customer_from'           => $row['customer_from'],
				'customer_to'             => $row['customer_to'],
				'metaforeas_name'         => $row['metaforeas_name'],
				'track_group_status_name' => $row['track_group_status_name'],
				'date_added'              => $row['date_added'],
				'view_href'               => $this->url->link('tracking/trackings/info','user_token=' . $this->session->data['user_token'] . '&track_id_group=' . $row['track_id_group'],true),
			];
		}
		
		$data['new_today']        	= $this->model_tracking_dashboard->getNewToday();
		$data['completed_month']  	= $this->model_tracking_dashboard->getCompletedThisMonth();
		$data['pending_month']  	= $this->model_tracking_dashboard->getPendingThisMonth();
		$data['problem_month']  	= $this->model_tracking_dashboard->getProblematicShipments();
	
		
		// Dashboard Extensions
		$dashboards = array();

		$this->load->model('setting/extension');

		// Get a list of installed modules
		$extensions = $this->model_setting_extension->getInstalled('dashboard');

		// Add all the modules which have multiple settings for each module
		foreach ($extensions as $code) {
			if ($this->config->get('dashboard_' . $code . '_status') && $this->user->hasPermission('access', 'extension/dashboard/' . $code)) {
				$output = $this->load->controller('extension/dashboard/' . $code . '/dashboard');

				if ($output) {
					$dashboards[] = array(
						'code'       => $code,
						'width'      => $this->config->get('dashboard_' . $code . '_width'),
						'sort_order' => $this->config->get('dashboard_' . $code . '_sort_order'),
						'output'     => $output
					);
				}
			}
		}
		// Dashboard Extensions
		$dashboards = array();

		$this->load->model('setting/extension');

		$extensions = $this->model_setting_extension->getInstalled('dashboard');

		// Add all the modules which have multiple settings for each module
		foreach ($extensions as $code) {
			if ($this->config->get('dashboard_' . $code . '_status') && $this->user->hasPermission('access', 'extension/dashboard/' . $code)) {
				$output = $this->load->controller('extension/dashboard/' . $code . '/dashboard');

				if ($output) {
					$dashboards[] = array(
						'code'       => $code,
						'width'      => $this->config->get('dashboard_' . $code . '_width'),
						'sort_order' => $this->config->get('dashboard_' . $code . '_sort_order'),
						'output'     => $output
					);
				}
			}
		}

		$sort_order = array();

		foreach ($dashboards as $key => $value) {
			$sort_order[$key] = $value['sort_order'];
		}

		array_multisort($sort_order, SORT_ASC, $dashboards);

		// Split the array so the columns width is not more than 12 on each row.
		$width = 0;
		$column = array();
		$data['rows'] = array();

		foreach ($dashboards as $dashboard) {
			$column[] = $dashboard;

			$width = ($width + $dashboard['width']);

			if ($width >= 12) {
				$data['rows'][] = $column;

				$width = 0;
				$column = array();
			}
		}

		if (!empty($column)) {
    			$data['rows'][] = $column;
		}

		if (DIR_STORAGE == DIR_SYSTEM . 'storage/') {
			$data['security'] = $this->load->controller('common/security');
		} else {
			$data['security'] = '';
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		// Run currency update
		if ($this->config->get('config_currency_auto')) {
			$this->load->model('localisation/currency');

			$this->model_localisation_currency->refresh();
		}

		$this->response->setOutput($this->load->view('common/dashboard', $data));
	}
}
