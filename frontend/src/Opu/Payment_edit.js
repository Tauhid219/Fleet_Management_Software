import React, { useState } from 'react';
import { useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useOptions, useRedirect } from '../hooks';

export default function Payment_edit() {
    const [msg, setmsg] = useState('');
    const { id } = useParams();
    const redirect = useRedirect();
    const drivers = useOptions('/drivers', setmsg);
    const form = useForm('/driver-payments',
        { driver_id: '', trans_date: '', amount: '', remarks: '' },
        { id, notify: setmsg, onSaved: () => redirect('/driverpaymentlist') },
    );

    return (
        <>
            <div className="hold-transition sidebar-mini">
                <div className="wrapper">
                    <Menu />
                    <div className="content-wrapper">
                        <div className="content-header">
                            <div className="container-fluid">
                                <div className="row mb-2">
                                    <div className="col-sm-6">
                                        <h1 className="m-0">Add Driver Payments</h1>
                                    </div>
                                    <div className="col-sm-6">
                                        <ol className="breadcrumb float-sm-right">
                                            <li className="breadcrumb-item"><a href="#">Home</a></li>
                                            <li className="breadcrumb-item active">Starter Page</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="content">
                            <div className="container-fluid">
                                <div className="row">
                                    <div className="col-lg-12">
                                        <div className="card card-primary">
                                            <div className="card-header">
                                                <h3 className="card-title">Payment Form</h3>
                                            </div>
                                            {/* <!-- /.card-header --> */}
                                            <div className="card-body">
{msg && <h4>{msg}</h4>}
                                                <div className=''>
                                                    <div className=''>
                                                        <div className="form-group">
                                                            <label>Driver</label>
                                                            <select {...form.field('driver_id')} className='form-control'>
                                                                <option value=''>Select Driver</option>

                                                                { drivers.map((d, i) =>
                                                                {
                                                                    return (
                                                                        <option value={ d.id } key={ i }>{ d.name }</option>
                                                                    )
                                                                }) }
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div className=''>
                                                        <div className="form-group">
                                                            <label>Transportation Date</label>
                                                            <input {...form.field('trans_date')} type="date" className="form-control" />
                                                        </div>
                                                        <div className="form-group">
                                                            <label>Amount</label>
                                                            <input {...form.field('amount')} type="text" className="form-control" />
                                                        </div>
                                                        <div className="form-group">
                                                            <label>Remarks</label>
                                                            <textarea {...form.field('remarks')} className="form-control" rows="3" placeholder="Enter ..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div className=''>

                                                        {/* <!-- /.card-body --> */}

                                                        <div className="card-footer">
                                                            <button type="submit" className="btn btn-primary" onClick={ form.save }>Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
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
        </>
    )
}
