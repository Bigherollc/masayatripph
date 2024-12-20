<!-- Modal -->
<div class="modal fade" id="editUserPermissionModal{{ $userPermission['id'] }}" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit User Permission</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" method="POST" action="/userPermission/update/{{ $userPermission['id'] }}">
                @csrf
                <div class="modal-body" style="max-height: 625px; overflow-y: scroll">
                    <input type="hidden" name="id" value="{{ $userPermission['id'] }}">
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">User Type:</label>
                        <select name="userTypeId" id="userTypeId" class="form-control">
                            <option value="" disabled hidden>Select User Type</option>
                            @foreach ($userTypes as $userType)
                                <option value="{{ $userType->id }}" {{ $userPermission['user_type']['id'] == $userType->id ? 'selected' : '' }}>{{ $userType->type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Permissions:</label>
                        <table style="width:100%">
                        <col width="130">
                        <col width="130">
                        <col width="130">
                        <col width="130">
                        <col width="130">
                        <tr>
                            <th></th>
                            <th style="text-align: center;">Create</th> 
                            <th style="text-align: center;">Read</th>
                            <th style="text-align: center;">Update</th>
                            <th style="text-align: center;">Delete</th>
                        </tr>
                        <tr>
                        <td>User Management</td>
                            <td style="text-align: center;">
                                <input id="userCreate" name="userCreate" type="checkbox" class="flat-red" @if($userPermission['userCreate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="userRead" name="userRead" type="checkbox" class="flat-red" @if($userPermission['userRead']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="userUpdate" name="userUpdate" type="checkbox" class="flat-red" @if($userPermission['userUpdate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="userDelete" name="userDelete" type="checkbox" class="flat-red" @if($userPermission['userDelete']) checked @endif>
                            </td>
                        </tr>

                        <tr>
                            <td>Hotel Management</td>
                            <td style="text-align: center;">
                                <input id="hotelCreate" name="hotelCreate" type="checkbox" class="flat-red" @if($userPermission['hotelCreate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="hotelRead" name="hotelRead" type="checkbox" class="flat-red" @if($userPermission['hotelRead']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="hotelUpdate" name="hotelUpdate" type="checkbox" class="flat-red" @if($userPermission['hotelUpdate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="hotelDelete" name="hotelDelete" type="checkbox" class="flat-red" @if($userPermission['hotelDelete']) checked @endif>
                            </td>
                        </tr>

                        <tr>
                            <td>Transactions</td>
                            <td style="text-align: center;">
                                <input id="transactionCreate" name="transactionCreate" type="checkbox" class="flat-red" @if($userPermission['transactionCreate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="transactionRead" name="transactionRead" type="checkbox" class="flat-red" @if($userPermission['transactionRead']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="transactionUpdate" name="transactionUpdate" type="checkbox" class="flat-red" @if($userPermission['transactionUpdate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="transactionDelete" name="transactionDelete" type="checkbox" class="flat-red" @if($userPermission['transactionDelete']) checked @endif>
                            </td>
                        </tr>
                        <tr>
                            <td>Travel Agency</td>
                            <td style="text-align: center;">
                                <input id="travelCreate" name="travelCreate" value="1" type="checkbox" class="flat-red" @if($userPermission['travelCreate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="travelRead" name="travelRead" value="1" type="checkbox" class="flat-red" @if($userPermission['travelRead']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="travelUpdate" name="travelUpdate" value="1" type="checkbox" class="flat-red" @if($userPermission['travelUpdate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="travelDelete" name="travelDelete" value="1" type="checkbox" class="flat-red" @if($userPermission['travelDelete']) checked @endif>
                            </td>   
                        </tr>
                        <tr>
                            <td>Dining</td>
                            <td style="text-align: center;">
                                <input id="diningCreate" name="diningCreate" value="1" type="checkbox" class="flat-red" @if($userPermission['diningCreate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="diningRead" name="diningRead" value="1" type="checkbox" class="flat-red" @if($userPermission['diningRead']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="diningUpdate" name="diningUpdate" value="1" type="checkbox" class="flat-red" @if($userPermission['diningUpdate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="diningDelete" name="diningDelete" value="1" type="checkbox" class="flat-red" @if($userPermission['diningDelete']) checked @endif>
                            </td>   
                        </tr>
                        <tr>
                            <td>Transportation</td>
                            <td style="text-align: center;">
                                <input id="transportationCreate" name="transportationCreate" value="1" type="checkbox" class="flat-red" @if($userPermission['transportationCreate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="transportationRead" name="transportationRead" value="1" type="checkbox" class="flat-red" @if($userPermission['transportationRead']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="transportationUpdate" name="transportationUpdate" value="1" type="checkbox" class="flat-red" @if($userPermission['transportationUpdate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="transportationDelete" name="transportationDelete" value="1" type="checkbox" class="flat-red" @if($userPermission['transportationDelete']) checked @endif>
                            </td>   
                        </tr>
                        <tr>
                            <td>Visa</td>
                            <td style="text-align: center;">
                                <input id="visaCreate" name="visaCreate" value="1" type="checkbox" class="flat-red" @if($userPermission['visaCreate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="visaRead" name="visaRead" value="1" type="checkbox" class="flat-red" @if($userPermission['visaRead']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="visaUpdate" name="visaUpdate" value="1" type="checkbox" class="flat-red" @if($userPermission['visaUpdate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="visaDelete" name="visaDelete" value="1" type="checkbox" class="flat-red" @if($userPermission['visaDelete']) checked @endif>
                            </td>   
                        </tr>
                        <tr>
                            <td>Voucher Management</td>
                            <td style="text-align: center;">
                                <input id="voucherCreate" name="voucherCreate" value="1" type="checkbox" class="flat-red" @if($userPermission['voucherCreate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="voucherRead" name="voucherRead" value="1" type="checkbox" class="flat-red" @if($userPermission['voucherRead']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="voucherUpdate" name="voucherUpdate" value="1" type="checkbox" class="flat-red" @if($userPermission['voucherUpdate']) checked @endif>
                            </td> 
                            <td style="text-align: center;">
                                <input id="voucherDelete" name="voucherDelete" value="1" type="checkbox" class="flat-red" @if($userPermission['voucherDelete']) checked @endif>
                            </td>   
                        </tr>
                    </table>
                    </div>

                    <div class="row justify-content-between">
                        <div class="col-md-4">
                            <a href="#" data-dismiss="modal" class="btn btn-sm btn-primary" style="width:100px;">Cancel</a>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-sm btn-success float-right" style="width:100px;">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
