<h3>Add Customer</h3>
<form action="{{ route('customer.update', $dataeditcustomer->customer_id) }}" method="POST">
    {{ csrf_field() }}
    @method('PUT')
    <label>Name:</label>
    <input type="text" name="name" value="{{$dataeditcustomer->name}}" required>
    <br>
    <label>Phone:</label>
    <input type="text" name="phone" value="{{$dataeditcustomer->phone}}" required>
    <br>
    <label>Address:</label>
    <textarea name="address">{{$dataeditcustomer->address}}</textarea>
    <br>
    <button type="submit">Update</button>
</form>
