import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useList } from '../hooks';

const List = () => {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/admins', setmsg);
    const form = useForm('/admins', { name: '', email: '', password: '' }, { notify: setmsg, onSaved: list.reload });

    return (
        <div className="hold-transition sidebar-mini">
            <div className="wrapper">
                <Menu />
                <div className="content-wrapper">
                    <div className="content-header">
                        <div className="container-fluid">
                            <div className="row mb-2">
                                <div className="col-sm-6">
                                    <h1 className="m-0">Admin List</h1>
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
                                <div className="col-lg-6">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h5 className="m-0">List</h5>
                                        </div>
                                        <div className="card-body">
                                            <table className='table table-bordered '>
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Role</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {list.rows.map((d, i) =>
                                                        <tr key={i}>
                                                            <td>{list.first + i}</td>
                                                            <td>{d.role}</td>
                                                            <td>{d.name}</td>
                                                            <td>{d.email}</td>
                                                            <td>
                                                                <i class="fa-sharp fa-solid fa-trash btn btn-danger btn-sm" onClick={() => list.remove(d.id)}></i>
                                                                <br/>
                                                                
                                                                <i class="fa-sharp fa-solid fa-pen-to-square btn btn-success btn-sm" onClick={() => navigate(`/edit/${d.id}`)}></i>

                                                            </td>
                                                        </tr>
                                                    )}
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                                <div className="col-lg-6">
                                    <div className="card card-primary card-outline">
                                        <div className="card-header">
                                            <h5 className="m-0">Add New</h5>
                                        </div>
                                        <div className="card-body">
                                            <h4>{msg}</h4>
                                            <table className='table table-bordered'>
                                                <tbody>
                                                    <tr>
                                                        <th>Name</th>
                                                        <td><input {...form.field('name')} type='text' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Email</th>
                                                        <td><input {...form.field('email')} type='text' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Password</th>
                                                        <td><input {...form.field('password')} type='password' className='form-control' /></td>
                                                    </tr>
                                                    <tr>
                                                        <td colSpan={2}><input type='submit' className='btn btn-block btn-primary' value="Save" onClick={form.save} /></td>
                                                    </tr>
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
    );
}

export default List;
