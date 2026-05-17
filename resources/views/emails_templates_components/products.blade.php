<table align="center" border="0" cellpadding="0" cellspacing="0" class="row-content stack" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-radius: 0; color: #000000; width: 500px; margin: 0 auto;" width="500">
   <tbody>
      <tr>
         @php
            if ($block===1) { $limit_lower = 0; $limit_upper = 2; }
            if ($block===2) { $limit_lower = 3; $limit_upper = 5; }
            if ($block===3) { $limit_lower = 6; $limit_upper = 8; }
            if ($block===4) { $limit_lower = 9; $limit_upper = 11; }
            if ($block===5) { $limit_lower = 12; $limit_upper = 14; }
            if ($block===6) { $limit_lower = 15; $limit_upper = 17; }
            $i = 0;
         @endphp
         @foreach ($products as $key => $item)

            @if ( ($key >= $limit_lower)&&($key <= $limit_upper) )
               <td class="column column-{{$i++}}" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 5px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;" width="33.333333333333336%">
                  <table border="0" cellpadding="0" cellspacing="0" class="image_block block-1" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
                     <tr>
                        <td class="pad" style="width:100%;padding-right:0px;padding-left:0px;">
                           <div align="center" class="alignment" style="line-height:10px">
                              <div class="padre" style="height: 125px; width: 125px; background-color: white; border: {{ $border_color ?? '#6eb356' }} solid 3px;">
                                 <img height="auto" src="{{( isset($item->images) || $item->images!=='') ? 'https://crmmundoenverde.com'.explode(',', $item->images)[0] : ''}}" style="max-height: 118px; border: 0; max-width: 118px;"/>
                              </div>
                           </div>
                        </td>
                     </tr>
                  </table>
                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-2" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;" width="100%">
                     <tr>
                        <td class="pad" style="padding-bottom:5px;padding-left:10px;padding-right:20px;padding-top:10px;">
                           <div style="color:{{ $font_color ?? '#000000' }};direction:ltr;font-family:'Ubuntu', Tahoma, Verdana, Segoe, sans-serif;font-size:18px;font-weight:700;letter-spacing:1px;line-height:120%;text-align:center;mso-line-height-alt:21.599999999999998px;">
                              <p style="margin: 0; text-align:center; height: 130px;">{{$item->name}}</p>
                           </div>
                        </td>
                     </tr>
                  </table>
                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-3" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;" width="100%">
                     <tr>
                        <td class="pad" style="padding-left:10px;padding-right:20px;">
                           <div style="color:{{ $font_color ?? '#000000' }};direction:ltr;font-family:'Ubuntu', Tahoma, Verdana, Segoe, sans-serif;font-size:18px;font-weight:700;letter-spacing:1px;line-height:120%;text-align:center;mso-line-height-alt:21.599999999999998px;">
                              @if (isset($item->sale_price))
                                 <p style="margin: 0; text-align:center; height: 20px;">{{ $item->sale_price }} €</p>
                              @elseif (isset($item->regular_price))
                                 <p style="margin: 0; text-align:center; height: 20px;">{{ $item->regular_price }} €</p>
                              @else
                                 <p style="margin: 0; text-align:center; height: 20px;"></p>
                              @endif
                           </div>
                        </td>
                     </tr>
                  </table>
                  <table border="0" cellpadding="0" cellspacing="0" class="button_block block-4" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
                     <tr>
                        <td class="pad" style="padding-bottom:5px;padding-left:5px;padding-right:20px;padding-top:5px;text-align:center;">
                           <div align="center" class="alignment"><!--[if mso]>
                              <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="https://www.example.com" style="height:37px;width:120px;v-text-anchor:middle;" arcsize="55%" stroke="false" fillcolor="#ea2020">
                              <w:anchorlock/>
                              <v:textbox inset="0px,0px,0px,0px">
                              <center dir="false" style="color:#ffffff;font-family:Tahoma, Verdana, sans-serif;font-size:18px">
                              <![endif]-->
                              <a href="{{ ($url_store.'/details/'.$item->seo) ?? '' }}" style="background-color:{{ $button_color ?? '#ea2020' }};border-bottom:0px solid transparent;border-left:0px solid transparent;border-radius:20px;border-right:0px solid transparent;border-top:0px solid transparent;color:#ffffff;display:inline-block;font-family:'Ubuntu', Tahoma, Verdana, Segoe, sans-serif;font-size:18px;font-weight:700;mso-border-alt:none;padding-bottom:5px;padding-top:5px;text-align:center;text-decoration:none;width:auto;word-break:keep-all;" target="_blank">
                                 <span style="word-break: break-word; padding-left: 20px; padding-right: 20px; font-size: 18px; display: inline-block; letter-spacing: 1px;">
                                    <span style="word-break: break-word; line-height: 27px;">
                                       <strong>Comprar</strong>
                                    </span>
                                 </span>
                              </a>
                              <!--[if mso]></center></v:textbox></v:roundrect><![endif]-->
                           </div>
                        </td>
                     </tr>
                  </table>
               </td>
            @endif 
         @endforeach
      </tr>
   </tbody>
</table>
