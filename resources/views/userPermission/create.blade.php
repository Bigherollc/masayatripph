<!-- Modal -->
<div class="modal fade" id="addUserPermissionModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Add User Permission
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                <form autocomplete="off" method="POST" action="/userPermission/store">
                @csrf
              

                    <div class="mb-3">
                            <label for="email">User Type</label>
                            <select name="userTypeId" id="userTypeId" name="userTypeId" class="form-control">
                                <option value="" disabled hidden selected>Select User Type</option>
                                @foreach ($userTypes as $userType)
                                    <option value="{{ $userType->id }}">{{ $userType->type }}</option>
                                @endforeach
                            </select>
                    </div><!--end form-group-->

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
                            <td style="text-align: center;"><input id="userCreate" name="userCreate" type="checkbox" class="flat-red" ></td> 
                            <td style="text-align: center;"><input id="userRead" name="userRead" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="userUpdate" name="userUpdate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="userDelete" name="userDelete" type="checkbox" class="flat-red" ></td>
                        </tr>
                        <tr>
                            <td>Hotel Management</td>
                            <td style="text-align: center;"><input id="hotelCreate" name="hotelCreate" type="checkbox" class="flat-red" ></td> 
                            <td style="text-align: center;"><input id="hotelRead" name="hotelRead" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="hotelUpdate" name="hotelUpdate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="hotelDelete" name="hotelDelete" type="checkbox" class="flat-red" ></td> 
                        </tr>
                        <tr>
                            <td>Transactions</td>
                            <td style="text-align: center;"><input id="transactionCreate" name="transactionCreate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="transactionRead" name="transactionRead" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="transactionUpdate" name="transactionUpdate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="transactionDelete" name="transactionDelete" type="checkbox" class="flat-red" ></td>
                        </tr>
                        <tr>
                            <td>Tours</td>
                            <td style="text-align: center;"><input id="travelCreate" name="travelCreate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="travelRead" name="travelRead" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="travelUpdate" name="travelUpdate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="travelDelete" name="travelDelete" value="1" type="checkbox" class="flat-red"></td> 
                        </tr>
                        <tr>
                            <td>Dining</td>
                            <td style="text-align: center;"><input id="diningCreate" name="diningCreate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="diningRead" name="diningRead" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="diningUpdate" name="diningUpdate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="diningDelete" name="diningDelete" value="1" type="checkbox" class="flat-red"></td> 
                        </tr>
                        <tr>
                            <td>Transportation</td>
                            <td style="text-align: center;"><input id="transportationCreate" name="transportationCreate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="transportationRead" name="transportationRead" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="transportationUpdate" name="transportationUpdate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="transportationDelete" name="transportationDelete" value="1" type="checkbox" class="flat-red"></td> 
                        </tr>
                        <tr>
                            <td>Visa</td>
                            <td style="text-align: center;"><input id="visaCreate" name="visaCreate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="visaRead" name="visaRead" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="visaUpdate" name="visaUpdate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="visaDelete" name="visaDelete" value="1" type="checkbox" class="flat-red"></td> 
                        </tr>
                        <tr>
                            <td>Voucher Management</td>
                            <td style="text-align: center;"><input id="voucherCreate" name="voucherCreate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="voucherRead" name="voucherRead" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="voucherUpdate" name="voucherUpdate" value="1" type="checkbox" class="flat-red"></td> 
                            <td style="text-align: center;"><input id="voucherDelete" name="voucherDelete" value="1" type="checkbox" class="flat-red"></td> 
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
                </form>
            </div>
        </div>
    </div>
</div>
