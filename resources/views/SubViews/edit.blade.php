@extends('layouts.admin')

@section('content')

                   
                       

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header"><h3>Data Table</h3></div>
                                    <div class="card-body">
                                        <table id="data_table" class="table">
                                            <thead>
                                                <tr>
                                                  
                                                    <th>Id</th>
                                                    <th >Subject</th>
                                                    <th>Email</th>
                                                    <th >message</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>001</td>
                                                    <td><img src="../img/users/1.jpg" class="table-user-thumb" alt=""></td>
                                                    <td>Erich Heaney</td>
                                                    <td>erich@example.com</td>
                                                    <td>
                                                        <div class="table-actions">
                                                            <a href="#"><i class="ik ik-eye"></i></a>
                                                            <a href="#"><i class="ik ik-edit-2"></i></a>
                                                            <a href="#"><i class="ik ik-trash-2"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        
                    </div>
                </div>
@endsection
            