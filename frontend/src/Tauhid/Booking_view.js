import React, { useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import { useForm, useOptions } from '../hooks';

export default function Booking_view () {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const { id } = useParams();
    const customers = useOptions('/customers', setmsg);
    const vehicles = useOptions('/vehicles', setmsg);
    const drivers = useOptions('/drivers', setmsg);
    const form = useForm('/bookings',
        { customer_id: '', vehicle_id: '', driver_id: '', type: '', start_location: '', end_location: '', start_date: '', end_date: '', approx_km: '', amount: '', status: '' },
        { id, notify: setmsg },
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
                                        <h1 className="m-0">Individual Booking Detail</h1>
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
                                                <h3 className="card-title">Booking Form</h3>
                                            </div>
                                            {/* <!-- /.card-header --> */ }
                                            <div className="card-body">
{msg && <h4>{msg}</h4>}
                                                <div className='row'>
                                                    <div className='col-md-4'>
                                                        <div className="form-group">
                                                            <label>Customer</label>
                                                            <select {...form.field('customer_id')} className='form-control' disabled>
                                                                <option value=''>Select Customer</option>

                                                                { customers.map((d, i) =>
                                                                {
                                                                    return (
                                                                        <option value={ d.id } key={ i }>{ d.name }</option>
                                                                    )
                                                                }) }
                                                            </select>
                                                        </div>
                                                        <div className="form-group">
                                                            <label>Vehicle</label>
                                                            <select {...form.field('vehicle_id')} className='form-control' disabled>
                                                                <option value=''>Select Vehicle</option>

                                                                { vehicles.map((d, i) =>
                                                                {
                                                                    return (
                                                                        <option value={ d.id } key={ i }>{ d.name }</option>
                                                                    )
                                                                }) }
                                                            </select>
                                                        </div>
                                                        <div className="form-group">
                                                            <label>Driver</label>
                                                            <select {...form.field('driver_id')} className='form-control' disabled>
                                                                <option value=''>Select Driver</option>

                                                                { drivers.map((d, i) =>
                                                                {
                                                                    return (
                                                                        <option value={ d.id } key={ i }>{ d.name }</option>
                                                                    )
                                                                }) }
                                                            </select>
                                                        </div>
                                                        <div className="form-group">
                                                            <label>Type</label><br />
                                                            <div className="form-control">
                                                                <input {...form.radio('type', 'single')} disabled />Single

                                                                <input {...form.radio('type', 'round')} disabled />Round
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div className='col-md-4'>
                                                        <div className="form-group">
                                                            <label>Start Location</label>
                                                            <input {...form.field('start_location')} type="text" className="form-control" disabled />
                                                        </div>
                                                        <div className="form-group">
                                                            <label>End Location</label>
                                                            <input {...form.field('end_location')} type="text" className="form-control" disabled />
                                                        </div>
                                                        <div className="form-group">
                                                            <label>Start Date</label>
                                                            <input {...form.field('start_date')} type="datetime-local" className="form-control" disabled />
                                                        </div>
                                                        <div className="form-group">
                                                            <label>End Date</label>
                                                            <input {...form.field('end_date')} type="datetime-local" className="form-control" disabled />
                                                        </div>
                                                    </div>
                                                    <div className='col-md-4'>
                                                        <div className="form-group">
                                                            <label>Approx. Km</label>
                                                            <input {...form.field('approx_km')} type="text" className="form-control" disabled />
                                                        </div>
                                                        <div className="form-group">
                                                            <label>Amount</label>
                                                            <input {...form.field('amount')} type="text" className="form-control" disabled />
                                                        </div>
                                                        <div className="form-group">
                                                            <label>Status</label>
                                                            <div className="">
                                                                <input {...form.radio('status', 'yet to start')} disabled />Yet to Start
                                                                <input {...form.radio('status', 'completed')} disabled />Completed
                                                                <input {...form.radio('status', 'on going')} disabled />On Going
                                                                <input {...form.radio('status', 'cancelled')} disabled />Cancelled
                                                            </div>
                                                        </div>
                                                        <div className="card-footer">
                                                            <button type="submit" className="btn btn-primary" onClick={ () => navigate('/bookinglist') }>Go Back</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {/* <!-- /.card-body --> */ }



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
