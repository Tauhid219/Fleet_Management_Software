import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useRedirect } from '../hooks';

export default function Edit_vandor() {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const redirect = useRedirect();
    const form = useForm('/vendors',
        { name: '', address: '', phone: '', email: '' },
        { id, notify: setmsg, onSaved: () => redirect('/vendor') },
    );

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
                                        <h1 className="m-0">Vendor List</h1>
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
                                                <h4>{msg || 'List'}</h4>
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

                                                                <input type='submit' className='btn btn-block btn-primary' value="Update" onClick={form.save} /> </td>
                                                        </tr>


                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>

                                    </div>

                                    </div>
                
                                    <Footer />
                                </div>
                            </div>
                        </div>
                        </div>
                        </div>

  )
}
