                            <form id="paymentForm" action="https://test.api.pg.runpaisa.com/transaction" target="_blank" method="post">
                                <div class="form-grid">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="agent_name" id="agent_name" value="qwer" readonly="">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="amount" id="amount" value="100" readonly="">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="name" id="name" placeholder="Customer Name*">
                                    </div>
                                    <div class="form-group">
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Email Address">
                                        <span id="email_error" style="color:red;"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Mobile Number*">
                                    </div>
                                    <div class="form-group">
                                        <select name="pg_partner" class="form-control" id="pg_partner">
                                            <option value=""> --Select--</option>
                                            <option value="cashfree">CASHFREE</option>
                                            <option value="cashfreea">CASHFREE A</option>
                                            <option value="cashfreenext">CASHFREE T+1</option>
                                            <option value="cashfreead">CASHFREE RUPAY</option>
                                            <option value="cashfreenextad">CASHFREE AD (T+1)</option>
                                            <option selected="" value="payu">PAYU</option>
                                            <option value="razorpay">RAZORPAY</option>
                                            <option value="easebuzz">EASEBUZZ</option>
                                            <option value="paytm">PAYTM</option>
                                            <option value="axis">AXIS</option>
                                            <option value="worldlinenext">WORLDLINE (T+1)</option>
                                            <option value="hdfc">HDFC</option>
                                            <option value="pine">PINE</option>
                                            <option value="easebuzzednext">EASEBUZZ ED NEXT</option>
                                            <option value="worldlineednext">WORLDLINE ED (T+1)</option>
                                            <option value="cashfreeed">CASHFREE ED</option>
                                            <option value="worldlineecnext">WORLDLINE EC (T+1)</option>
                                            <option value="payued">PAYU ED</option>
                                            <option value="payuecom">PAYU ECOM</option>
                                            <option value="billdesk">BILLDESK</option>
                                            <option value="razorpayseg">RAZORPAYSEG</option>
                                            <option value="razorpaysegedu">RAZORPAYSEG EDU</option>
                                            <option value="cashfreesegedu">CASHFREE SEG EDU</option>
                                            <option value="worldlinesegedu">WORLDLINE SEG EDU</option>
                                            <option value="razorpaywallet">RAZORPAY WALLET</option>
                                            <option value="razorpayedu">RAZORPAY EDU</option>
                                            <option value="razorpayolbuiz">RAZORPAY OLBUIZ</option>
                                            <option value="worldlinecrowpefast">WORLDLINE CROWPE FAST</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="id" value="1">
                                <input type="hidden" name="pg_id" value="1b61bcc0a231616d3b36bad4155c356892025491817">
                                <button type="submit" class="btn btn-primary btn-style mt-3" id="paymentButton" style="float:right;">Proceed To Payment</button>
                            </form>