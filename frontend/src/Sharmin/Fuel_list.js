import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Menu from '../Menu';
import Footer from '../Footer';
import Pager from '../Pager';
import { useList } from '../hooks';

export default function Fuel_list() {
    const [msg, setmsg] = useState('');
    const navigate = useNavigate();
    const list = useList('/fuels', setmsg);

    return (
       <div className="hold-transition sidebar-mini">
      <div className="wrapper">
 <Menu/>
        <div className="content-wrapper pb-2 mb-0 ">
          <div className="content-header ">
            <div className="container-fluid ">
              <div className="row mb-2 " >
                <div className="col-sm-6 "  >
                </div>
                <div className="col-sm-6">
                  <ol className="breadcrumb float-sm-right">
                    <li className="breadcrumb-item">
                      <a href="#">Fuel</a>
                    </li>
                    <li className="breadcrumb-item active">Add Fuel</li>
                  </ol>
                </div>
                <h4 className="font-warning">{msg}</h4>
              </div>
            </div>
          </div>


  <div className="content">
            <div className="container-fluid">
              <section className="card">
                <div className="card-body">
          <div className="card card-primary card-outline">
                <div className="card-header bg-primary">
                  <h3 className="m-0">Fuel Info</h3>
                </div>
                {/* <div className="card-body"> */}
                <table className="table table-bordered">
                  <thead>
                    <tr>
                      <th>SL</th>
                      <th>Fill_Date</th>
                      <th>DriverName</th>
                      <th>VehicleName</th>
                      <th>Quantity</th>
                      <th>Odometer</th>
                      <th>Amount</th>
                      <th>Remarks</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    {list.rows.map((d, i) => (
                      <tr key={i}>
                        <td>{list.first + i}</td>
                        <td>{d.fill_date}</td>
                        <td>{d.driver_name}</td>
                        <td>{d.vehicle_name}</td>
                        <td>{d.qty}</td>
                        <td>{d.odometer}</td>
                        <td>{d.amount}</td>
                        <td>{d.remarks}</td>

                        <td>
                          <button
                            className="btn btn-success"
                            onClick={() => navigate(`/fuel_edit/${d.id}`)}  >
                            <i class="fa fa-edit"></i>
                          </button>
                          &nbsp;&nbsp;
                          <button
                            className="btn btn-danger"
                            onClick={() => list.remove(d.id)}
                          >
                            <i class="fa fa-trash"></i>
                          </button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
<Pager {...list.pager} />
              </div>
            </div>
          </section>
         
          <br />
          <br />
          <br />
          <br />
          <br />
        </div>
      </div>
    </div>
    <Footer />
    </div>
    </div>
   
 
  )
}
