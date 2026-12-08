<?php
class ControllerExtensionModuleAddOrderFile extends Controller {
	
	public function install() {

		/*
		 Table structure for table `oc_mppoll`
		*/
		$this->db->query("CREATE TABLE IF NOT EXISTS `".DB_PREFIX."order_attachment` (
		  `oc_order_attachment_id` int NOT NULL,
		  `order_id` int NOT NULL,
		  `filename` text NOT NULL
		) ENGINE=InnoDB DEFAULT CHARSET=latin1;");

	}
	
	public function index(){
		
		$this->load->language('extension/module/addorderfile');
		$this->document->setTitle(strip_tags('افزودن فایل توسط مشتری'));
		
		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('module_addorderfile', $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('extension/module/addorderfile', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
		}
		$data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=payment', true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/payment/digipay', 'user_token=' . $this->session->data['user_token'], true)
        );
		
		$data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');
		$data['text'] = 'پشتیبانی توسط iSabad.com';

        $this->response->setOutput($this->load->view('extension/module/addorderfile', $data));
	}
	
	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/module/addorderfile')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
	
	public function uninstall() {
		$this->db->query("DROP TABLE `" . DB_PREFIX . "order_attachment`");
	}
}