<?php

namespace App\Controllers;

use App\Models\PassSlipModel;

class PassSlip extends BaseController
{

    public function form()
    {
        return view('pass-slip/form');
    }

    public function submit()
    {
        $model = new PassSlipModel();

        $data = [
            'employee_name' => $this->request->getPost('employee_name'),
            'department' => $this->request->getPost('department'),
            'date_submitted' => $this->request->getPost('date_submitted'),
            'purpose' => $this->request->getPost('purpose'),
            'reason' => $this->request->getPost('reason'),
            'departure' => $this->request->getPost('departure'),
            'return_time' => $this->request->getPost('return_time'),
            'status' => 'Pending'
        ];

        $id = $model->insert($data);

        require_once APPPATH.'Libraries/phpqrcode/qrlib.php';

        $qrData = base_url('pass-slip/guard/'.$id);

        $path = FCPATH.'qrcodes/';
        $file = $path.'pass_'.$id.'.png';

        \QRcode::png($qrData, $file, 'H', 6);

        $model->update($id, [
            'qr_code' => 'qrcodes/pass_'.$id.'.png'
        ]);

        return view('pass-slip/success', [
            'qr' => 'qrcodes/pass_'.$id.'.png'
        ]);
    }

    public function view($id)
    {
        $model = new PassSlipModel();

        $data['pass'] = $model->find($id);

        return view('pass-slip/view', $data);
    }

    public function guard($id)
    {
        $model = new PassSlipModel();

        $data['pass'] = $model->find($id);

        return view('pass-slip/guard', $data);
    }

    public function setOut($id)
    {
        $model = new PassSlipModel();

        $model->update($id, [
            'actual_out' => date('H:i:s'),
            'status' => 'Out'
        ]);

        return redirect()->back();
    }

    public function setReturn($id)
    {
        $model = new PassSlipModel();

        $model->update($id, [
            'actual_return' => date('H:i:s'),
            'status' => 'Returned'
        ]);

        return redirect()->back();
    }
}