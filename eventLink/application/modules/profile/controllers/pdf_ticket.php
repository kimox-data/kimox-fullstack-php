<?php

// Load Dompdf
            require_once(APPPATH . 'third_party/dompdf/autoload.inc.php');
            $dompdf = new \Dompdf\Dompdf();

            // Your HTML content
            $html = '
            <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        .ticket {
                            border: 1px solid #000;
                            padding: 20px;
                            width: 100%;
                            max-width: 500px;
                            margin: auto;
                        }
                        .header {
                            background-color: #0066cc;
                            color: white;
                            padding: 10px;
                            text-align: center;
                            font-size: 24px;
                        }
                        .info {
                            margin-top: 20px;
                            font-size: 16px;
                        }
                        .label {
                            font-weight: bold;
                        }
                    </style>
                </head>
                <body>
                    <div class="ticket">
                        <div class="header">Event Ticket</div>
                        <div class="info">
                            <p><span class="label">Ticket ID:</span> ' . $ticket_id . '</p>
                            <p><span class="label">Name:</span> John Doe</p>
                            <p><span class="label">Date:</span> ' . date('Y-m-d') . '</p>
                            <p><span class="label">Seat:</span> A12</p>
                        </div>
                    </div>
                </body>
            </html>';

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A5', 'landscape'); // A5 for a ticket feel
            $dompdf->render();

            // Output to browser (for testing)
            $dompdf->stream("ticket_" . $ticket_id . ".pdf", array("Attachment" => false));

            // To save locally (optional)
            // file_put_contents(FCPATH . 'assets/tickets/ticket_' . $ticket_id . '.pdf', $dompdf->output());