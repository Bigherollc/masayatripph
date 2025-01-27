<?php

namespace Modules\MasayaPoints\Livewire;

use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsOrder;
use Modules\MasayaPoints\Models\MasayaPointsPrice;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;
use App\Models\User;
use Modules\MasayaPoints\Services\MasayaPointsService;

class OrdersForm extends Component
{
    public $id;
    public $users;
    public $currencies;
    public $statuses;

    #[Rule('required')]
    public $user_id = null;

    #[Rule('required|integer')]
    public $points = 0;

    #[Rule('required|integer')]
    public $extra_points = 0;

    #[Rule('required')]
    public $currency = 'PHP';

    #[Rule('required|integer')]
    public $price = 0;

    #[Rule('nullable')]
    public $payment_method = null;

    #[Rule('required')]
    public $status = 'pending';

    public function create()
    {
        $this->validate();

        if ($this->id) {
            $order = MasayaPointsOrder::findOrFail($this->id);

            $added_points = 0;
            $description = '';
            if($this->points > $order->points){
                $added_points += $this->points - $order->points;
                $description .= 'Update points from ' . $order->points . ' to ' . $this->points.' ';
            }

            if($this->extra_points > $order->extra_points){
                $added_points += $this->extra_points - $order->points;
                $description .= 'Update extra points from ' . $order->extra_points . ' to ' . $this->extra_points;
            }

            $order->update([
                'user_id' => $this->user_id,
                'points' => $this->points,
                'extra_points' => $this->extra_points,
                'currency' => $this->currency,
                'price' => $this->price,
                'payment_method' => $this->payment_method,
                'status' => $this->status
            ]);

            if($added_points > 0 && $this->status == 'paid'){
                (new MasayaPointsService)->add($order->user_id,$added_points,$description);
            }   

            session()->flash('success', 'Masaya Points Order updated successfully.');

        } else {

            MasayaPointsOrder::create([
                'user_id' => $this->user_id,
                'points' => $this->points,
                'extra_points' => $this->extra_points,
                'currency' => $this->currency,
                'price' => $this->price,
                'payment_method' => $this->payment_method,
                'status' => $this->status
            ]);

            if($this->status == 'paid'){

                $description = 'Admin Create Order '.$this->points.' Points for '.$this->currency.' '.$this->price.' ';
                if($this->extra_points > 0){
                    $description .= ' '. $this->extra_points.' Extra Points Granted';
                } 

                (new MasayaPointsService)->add($this->user_id,($this->points + $this->extra_points),$description);
            }

            session()->flash('success', 'Masaya Points Order created successfully.');
        }

        $this->reset();

        return redirect()->to('/admin/masaya-points/orders');
    }

    public function cancel()
    {
        $this->reset();
    }

    public function mount($id = null)
    {
        info($id);
        if ($id) {
            $order = MasayaPointsOrder::findOrFail($id);
            $this->user_id = $order->user_id;
            $this->points = $order->points;
            $this->extra_points = $order->extra_points;
            $this->currency = $order->currency;
            $this->price = $order->price;
            $this->payment_method = $order->payment_method;
            $this->status = $order->status;
        }
    }

    public function render()
    {   
        $this->currencies = [
            [
                'value' => 'PHP',
                'title' => 'PHP'
            ],
            [
                'value' => 'USD',
                'title' => 'USD'
            ],
            [
                'value' => 'SGD',
                'title' => 'SGD'
            ],
            [
                'value' => 'HKD',
                'title' => 'HKD'
            ],
            [
                'value' => 'CNY',
                'title' => 'CNY'
            ],
            [
                'value' => 'IDR',
                'title' => 'IDR'
            ]
        ];

        $this->statuses = [
            [
                'value' => 'pending',
                'title' => 'Pending'
            ],
            [
                'value' => 'paid',
                'title' => 'Paid'
            ],
            [
                'value' => 'failed',
                'title' => 'Failed'
            ],
            [
                'value' => 'refunded',
                'title' => 'Refunded'
            ]
        ];
        
        $this->users = User::with('userType')->where('userTypeId', 3)->with('customer')->get()->map(function ($user) {
            return [
                'value' => $user->id,
                'title' => $user->firstName.' '.$user->lastName,
            ];
        });
        return view('masayapoints::livewire.orders.form');
    }
}
