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
                <td style="text-align: center">
                    <img height="auto" src="{{ config('app.url') }}/logo/logo.png" style="height:auto;width:120px;" />
                </td>
            </tr>
        </tbody>
      </table>
    </div>

    <div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:600px;">
        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="margin:0px auto;max-width:1024px;vertical-align:top;" width="100%">
            <tr>
              <td align="left" style="font-size:15px;padding:10px 25px;word-break:break-word;">
                <div style="font-family:'Roboto Condense';font-size:14px;line-height:20px;text-align:justify;color:black;">
                    <p style="text-transform: capitalize">Dear {{ $subscription->user->name }}, </p>

                    <p>We hope you've been enjoying your experience with AkaunSimple. We're reaching out to remind you that your subscription period is ending soon.</p>

                    <p>Subscription Expiration Details: </p>

                    <ul style="font-weight:bold;">
                        <li>Subscription End Date : {{ \Carbon\Carbon::parse($subscription->end_date)->format('d F Y') }}</li>
                        <li>Days Remaining : {{ \Carbon\Carbon::now()->diffInDays($subscription->end_date) }}</li>
                    </ul>

                    <p>We believe that AkaunSimple can greatly benefit your organization, and we would love to continue serving you beyond this period. </p>

                    <p>To continue subscription or if you have any questions about our plans, pricing, or features, please don't hesitate to contact our sales team at support@akaunsimple.com </p>

                    <p>Thank you for choosing AkaunSimple. We look forward to continuing our partnership and helping you achieve your goals. </p>

                    <br>
                    <p>Best regards,
                        <br>
                        <span><b>AkaunSimple</b></span>
                    </p>

                </div>
              </td>
            </tr>
          </table>
    </div>

    <div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:600px;">
        <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
          <tbody>
            <tr>
                <td>
                    <div style="font-size:12px;line-height:1;text-align:center">
                      AS Plus Technology Sdn Bhd <small>(1496582-U)<small>

                      <br><br>
                      <a style="font-size:12px;line-height:1;text-align:center" href="{{ config('app.url') }}" target="_blank">{{ config('app.url') }}</a>
                    </div>
                  </td>
            </tr>
          </tbody>
        </table>
    </div>
</body>

</html>
