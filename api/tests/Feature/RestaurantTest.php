<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RestaurantTest extends TestCase {
    use DatabaseTransactions;

    private function requestData(): array {
        return ['name'=>'Sample Guest','phone'=>'0600000000','email'=>'guest@example.test',
          'guests'=>2,'date'=>now('Africa/Casablanca')->addDays(2)->toDateString(),'time'=>'19:00'];
    }

    public function test_menu_and_schedule_are_public(): void {
        $this->getJson('/api/catalog')->assertOk()->assertJsonCount(24,'products')->assertJsonCount(7,'music');
    }

    public function test_reservations_require_availability_and_prevent_duplicates(): void {
        $data=$this->requestData();
        $this->postJson('/api/reservations',array_replace($data,['time'=>'23:00']))->assertUnprocessable();
        $this->postJson('/api/reservations',$data)->assertCreated()->assertJsonPath('status','pending');
        $this->postJson('/api/reservations',$data)->assertUnprocessable();
    }

    public function test_staff_permission_and_capacity_at_confirmation(): void {
        $data=$this->requestData();
        $this->getJson('/api/manage/reservations')->assertNotFound();
        foreach(['one','two'] as $name){
            $this->postJson('/api/reservations',array_replace($data,['guests'=>24,'email'=>"$name@example.test"]))->assertCreated();
        }
        $requests=DB::table('reservations')->join('customers','customer_id','=','customers.id')->whereIn('email',['one@example.test','two@example.test'])->orderBy('reservations.id')->pluck('reservations.id');
        $user=new User(['name'=>'Reservations Staff','email'=>'staff@example.test','password'=>'temporary-test-password']);
        $user->role_id=3;
        $user->save();
        $this->actingAs($user);
        $this->getJson('/api/manage/reservations')->assertOk();
        $this->postJson('/api/manage/products',['delete'=>true,'id'=>1])->assertNotFound();
        $this->postJson('/api/manage/reservations',['id'=>$requests[0],'status'=>'confirmed'])->assertOk();
        $this->postJson('/api/manage/reservations',['id'=>$requests[1],'status'=>'confirmed'])->assertUnprocessable();
    }
}