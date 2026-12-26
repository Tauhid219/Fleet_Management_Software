import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useList } from '../hooks';

export default function Vendorlist() {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/vendors', setmsg);
    const form = useForm('/vendors', { name: '', address: '', phone: '', email: '' }, { notify: setmsg, onSaved: list.reload });

    return (
        <div>
            <div className="hold-transition sidebar-mini">
                <div className="wrapper">
                    <Menu />
                    <div className="content-wrapper">
                        <div className="content-header">
                            <div className="container-fluid">
                                <div className="row mb-2">
                                    <div className="col-sm-6">
                                        <h1 className="m-0">Add Vendor</h1>
                                    </div>
                                    <div className="col-sm-6">
                                        <ol className="breadcrumb float-sm-right">
                                            <li className="breadcrumb-item"><a href="#">Home</a></li>
                                            <li className="breadcrumb-item active">Admin List</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="content">
                            <div className="container-fluid">
                                <div className="row">

                                    <div className="col-lg-12">
                                        <div className="card card-primary card-outline">
                                            <div className="card-header">
                                                <h5 className="m-0">Add New</h5>
                                            </div>
                                            <div className="card-body">
                                                <h4>{msg || 'Vendor List'}</h4>
                                                <table className='table table-bordered'>
                                                    <tbody>
                                                        <tr>
                                                            <th>Name</th>
                                                            <td><input {...form.field('name')} type='text' className='form-control' />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Address</th>
                                                            <td><input {...form.field('address')} type='text' className='form-control' /></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Phone Number</th>
                                                            <td><input {...form.field('phone')} type='text' className='form-control' /></td>

                                                            
                                                        </tr>

                                                        <tr>
                                                            <th>Email</th>
                                                            <td><input {...form.field('email')} type='text' className='form-control' /> </td>
                                                          
                                                        </tr>


                                                        <tr >
                                                            <td colSpan={2}>

                                                                <input type='submit' className='btn btn-block btn-primary' value="Save" onClick={form.save} /> </td>
                                                        </tr>


                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>





                                    <div className="col-lg-12">
                                        <div className="card card-primary card-outline">
                                            <div className="card-header">
                                                <h5 className="m-0">List</h5>
                                            </div>
                                            <div className="card-body">
                                                <table className='table table-bordered'>
                                                    <thead>
                                                        <tr>
                                                            <th>SL</th>
                                                            <th>Name</th>
                                                            <th>Address</th>
                                                            <th>Phone</th>
                                                            <th>Email</th>
                                                            <th colSpan="2">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {list.rows.map((d, i) =>
                                                            <tr key={i}>
                                                                <td>{list.first + i}</td>
                                                                <td>{d.name}</td>
                                                                <td>{d.address}</td>
                                                                <td>{d.phone}</td>
                                                                <td>{d.email}</td>

                                                               <td><button class="btn btn-danger" onClick={ () => list.remove(d.id) }>Delete</button></td> 

                                                                <td><button 
                                                                onClick={()=>navigate(`/editvendors/${d.id}`)} class="btn btn-success">Edit</button></td>



                                                            </tr>
                                                        )}
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>





                                </div>

                            </div>
                        </div>

                    </div>

                    <Footer />
                </div>
            </div>
        </div>
    )
}
