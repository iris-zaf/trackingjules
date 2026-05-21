<?php
class ControllerExtensionModuleImageManager extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('extension/module/image_manager');

		$this->document->setTitle($this->language->get('title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('module_image_manager', $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
		}

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title_page'),
			'href' => $this->url->link('extension/module/image_manager', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/module/image_manager', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

		if (isset($this->request->post['module_image_manager_status'])) {
			$data['module_image_manager_status'] = $this->request->post['module_image_manager_status'];
		} else {
			$data['module_image_manager_status'] = $this->config->get('module_image_manager_status');
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/module/image_manager', $data));
	}
	
	public function install() {
		$this->model_user_user_group->addPermission($this->user->getGroupId(), 'access', 'extension/module/image_manager');
		$this->model_user_user_group->addPermission($this->user->getGroupId(), 'modify', 'extension/module/image_manager');
	}

	public function uninstall() {
		$this->model_user_user_group->removePermission($this->user->getGroupId(), 'access', 'extension/module/image_manager');
		$this->model_user_user_group->removePermission($this->user->getGroupId(), 'modify', 'extension/module/image_manager');
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/module/image_manager')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}