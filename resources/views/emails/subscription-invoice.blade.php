<!doctype html>
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
  <title>
  </title>
  <!--[if !mso]>-->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!--<![endif]-->
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://use.fontawesome.com/963d77854a.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Roboto Condense:wght@400;700&display=swap" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css2?family=Edwardian Script Itc:wght@400;700&display=swap" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet" type="text/css">

  <style type="text/css">
    #outlook a {
      padding: 0;
    }

    body {
      margin: 0;
      padding: 0;
      -webkit-text-size-adjust: 100%;
      -ms-text-size-adjust: 100%;
      font-family:'Roboto Condense',sans-serif;
    }

    table,
    td {
      border-collapse: collapse;
      mso-table-lspace: 0pt;
      mso-table-rspace: 0pt;
    }

    img {
      border: 0;
      height: auto;
      line-height: 100%;
      outline: none;
      text-decoration: none;
      -ms-interpolation-mode: bicubic;
    }

    p {
      display: block;
      margin: 13px 0;
    }
    @media only screen and (min-width:480px) {
      .mj-column-per-100 {
        width: 100% !important;
        max-width: 100%;
      }
    }

    @media only screen and (max-width:480px) {
      table.mj-full-width-mobile {
        width: 100% !important;
      }

      td.mj-full-width-mobile {
        width: auto !important;
      }
    }
  </style>
</head>

<body style="background:#ffffff;">
    <div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:600px;">
      <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
        <tbody>
            <tr>
                <td style="text-align: left">
                    <img height="auto" src="{{ config('app.url') }}/logo/logo.png" style="height:auto;width:120px;" />
                </td>

                <td align="right">
                    <div style="font-weight:600;color:#1F2A44;font-size:25px;line-height:1;padding:6px 10px;">
                        INVOICE
                    </div>

                    <table>
                        <tr>
                            <td style="font-size:10px;text-align:left;padding:0px 10px;">Invoice Number</td>
                            <td style="font-size:10px;text-align:left;"> : </td>
                            <td style="font-size:10px;text-align:right;padding:0px 10px;">{{ $subscription->order_ref }} </td>
                        </tr>

                        <tr>
                            <td style="font-size:10px;text-align:left;padding:0px 10px;">Invoice Date</td>
                            <td style="font-size:10px;text-align:left;"> : </td>
                            <td style="font-size:10px;text-align:right;padding:0px 10px;">{{ \Carbon\Carbon::parse($subscription->payment_paid_at)->format('d F Y')}} </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
      </table>
    </div>

    <br><br>

    <div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:600px;">
        <table border="1" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
          <tbody>
            <tr>
                <th style="font-size:12px;padding:10px 0;text-align:center;">
                    Transaction Details
                </th>
            </tr>

            <tr>
                <td style="font-size:12px;padding:10px 0;">
                    <table align="center">
                        <tr>
                            <td style="text-align:left;padding:0px 10px;"> Company Name</td>
                            <td style="text-align:left;"> : </td>
                            <td style="text-align:left;padding:0px 10px;"> 	{{ $subscription->user->team->name }}</td>
                        </tr>

                        <tr>
                            <td style="text-align:left;padding:0px 10px;"> Package Plan</td>
                            <td style="text-align:left;"> : </td>
                            <td style="text-align:left;padding:0px 10px;"> {{ $subscription->package->name }}</td>
                        </tr>

                        <tr>
                            <td style="text-align:left;padding:0px 10px;"> Package Amount</td>
                            <td style="text-align:left;"> : </td>
                            <td style="text-align:left;padding:0px 10px;"> RM {{ number_format($subscription->price,2) }}</td>
                        </tr>

                        <tr>
                            <td style="text-align:left;padding:0px 10px;"> Transaction ID</td>
                            <td style="text-align:left;"> : </td>
                            <td style="text-align:left;padding:0px 10px;"> {{ $subscription->billing_id}}</td>
                        </tr>

                        <tr>
                            <td style="text-align:left;padding:0px 10px;"> Transaction Date</td>
                            <td style="text-align:left;"> : </td>
                            <td style="text-align:left;padding:0px 10px;"> 	{{ \Carbon\Carbon::parse($subscription->payment_paid_at)->format('d F Y')}}</td>
                        </tr>

                        <tr>
                            <td style="text-align:left;padding:0px 10px;"> Transaction Time</td>
                            <td style="text-align:left;"> : </td>
                            <td style="text-align:left;padding:0px 10px;"> {{ \Carbon\Carbon::parse($subscription->payment_paid_at)->format('H:i:s A')}}</td>
                        </tr>
                    </table>
                </td>
            </tr>
          </tbody>
        </table>
    </div>

    <br>

    <div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:600px;">
        <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
          <tbody>
            <tr>
              <td style="direction:ltr;font-size:0px;padding:20px 0;text-align:center;">
                <div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">
                  <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                    <tr>
                      <td align="center" style="font-size:0px;padding:10px 25px;word-break:break-word;">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
                          <tbody>
                            <tr>
                              <td>
                                  <div style="font-size:12px;line-height:1;text-align:center">
                                    Please retain this receipt for future reference

                                    <br><br>
                                    AS Plus Technology Sdn Bhd <small>(1496582-U)<small>

                                    <br><br>
                                    <a style="font-size:12px;line-height:1;text-align:center" href="{{ config('app.url') }}" target="_blank">{{ config('app.url') }}</a>
                                  </div>
                                </td>
                            </tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                  </table>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
    </div>
</body>

</html>
