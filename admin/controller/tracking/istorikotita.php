<?php
class ControllerTrackingIstorikotita extends Controller {
    private $error = array();

    public function index() {
        $this->load->model('tracking/istorikotita');
        $this->document->setTitle('Ιστορικό Tracking');
        $data['heading_title'] = 'Ιστορικό Tracking';

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        $data['user_token']  = $this->session->data['user_token'];
        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('tracking/istorikotita', $data));
    }

    public function getTrackDetailsAjax() {
        $this->load->model('tracking/istorikotita');

        $barcode_scan = isset($this->request->get['barcode_scan']) ? $this->request->get['barcode_scan']: '';

        $json = array();
        if (!empty($barcode_scan)) {
            $json = $this->model_tracking_istorikotita->getTrackIstorikotita($barcode_scan);
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'tracking/istorikotita')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        return !$this->error;
    }
}
?>