<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keushi Primary School - ID Card</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            padding: 20px;
        }
        
        .container {
            display: flex;
            flex-direction: column;
            gap: 30px;
            max-width: 1200px;
            width: 100%;
            align-items: center;
        }
        
        .header {
            text-align: center;
            color: white;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .card-container {
            display: flex;
            justify-content: center;
            height: 8.56cm;
            width: 5.4cm;
        }
        
        .id-card {
            height: 100%;
            width: 100%;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            border: 5px solid transparent;
            background-clip: padding-box;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-header {
            background: linear-gradient(to right, #1a73e8, #1a5cb8);
            color: white;
            padding: 10px;
            text-align: center;
            position: relative;
            overflow: hidden;
            height: 30%;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 60%);
            transform: rotate(30deg);
        }
        
        .logo {
            width: 40px;
            height: 40px;
            background-color: white;
            border-radius: 50%;
            margin: 0 auto 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1rem;
            color: #1a73e8;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }
        
        .school-name {
            font-size: 0.7rem;
            font-weight: bold;
            margin-bottom: 3px;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
        }
        
        .school-type {
            font-size: 0.45rem;
            font-style: italic;
            opacity: 0.9;
            position: relative;
            z-index: 1;
            top: -4px
            
        }
        
        .school-address {
            font-size: 0.5rem;
            margin-top: 1px;
            position: relative;
            z-index: 1;
        }
        
        .id-title {
            background: linear-gradient(to right, #e8f0fe, #d2e3fc);
            color: #1a73e8;
            text-align: center;
            padding: 2px;
            font-weight: bold;
            font-size: 0.65rem;
            letter-spacing: 0.5px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .card-content {
            padding: 8px;
            display: flex;
            flex-direction: column;
            height: 60%;
        }
        
        .photo-section {
            display: flex;
            margin-bottom: 8px;
            height: 60%;
        }
        
        .student-info {
            flex: 1;
            padding-right: 5px;
        }
        
        .info-row {
            margin-bottom: 1px;
            display: flex;
            border-bottom: 1px dashed #eee;
            padding-bottom: 2px;
            font-size: 0.55rem;
        }
        
        .info-label {
            font-weight: bold;
            min-width: 50px;
            color: #555;
            display: flex;
            align-items: center;
        }
        
        .info-label i {
            margin-right: 3px;
            color: #1a73e8;
            font-size: 0.5rem;
        }
        
        .info-value {
            color: #333;
            font-weight: 500;
            font-size: 0.55rem;
        }
        
        .photo-container {
            width: 60px;
            height: 70px;
            border: 2px solid #1a73e8;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }
        
        .photo-text {
            color: #888;
            font-size: 0.45rem;
            text-align: center;
            padding: 5px;
            z-index: 1;
        }
        
        .address-section {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            padding: 3px;
            border-radius: 5px;
            margin-bottom: 8px;
            border-left: 3px solid #1a73e8;
            font-size: 0.55rem;
        }
        
        .address-title {
            font-weight: bold;
            margin-bottom: 3px;
            color: #444;
            display: flex;
            align-items: center;
            font-size: 0.55rem;
        }
        
        .address-title i {
            margin-right: 5px;
            color: #1a73e8;
            font-size: 0.5rem;
        }
        
        .address-content {
            font-size: 0.55rem;
            color: #555;
            padding-left: 15px;
        }
        
        .signature-section {
            text-align: right;
            margin-top: 5px;
            padding-top: 5px;
            border-top: 1px dashed #ddd;
            position: relative;
            font-size: 0.55rem;
        }
        
        .signature-label {
            font-style: italic;
            color: #555;
            margin-bottom: 2px;
        }
        
        .principal-text {
            font-weight: bold;
            color: #333;
        }
        
        .card-footer {
            background: linear-gradient(to right, #1a73e8, #1a5cb8);
            height: 5px;
        }
        
        /* .security-strip {
            position: absolute;
            top: 30%;
            left: 0;
            width: 100%;
            height: 3px;
            background: repeating-linear-gradient(45deg, #1a73e8, #1a73e8 5px, #ffce00 5px, #ffce00 10px);
        } */
        
        .id-number {
            position: absolute;
            bottom: 8px;
            right: 8px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #1a73e8;
            font-size: 0.5rem;
            letter-spacing: 1px;
        }
        
        .id_session{
            font-size: 0.4rem;
            text-align: center;
        }
        .actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(to right, #1a73e8, #1a5cb8);
            color: white;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: linear-gradient(to right, #6c757d, #5a6268);
        }
        
        @media (max-width: 500px) {
            .card-container {
                width: 90%;
                max-width: 5.4cm;
            }
            
            .photo-section {
                flex-direction: column-reverse;
            }
            
            .photo-container {
                margin: 0 auto 10px;
                width: 50px;
                height: 60px;
            }
            
            .student-info {
                padding-right: 0;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .actions {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="card-container">
            <div class="id-card">
                <div class="card-header">
                    <div class="logo">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="school-name">KEUSHI PRIMARY SCHOOL</div>
                    <!-- <div class="school-type">(Govt. Sponsored) -->
                    <div class="school-address">Keushi, Arjuni, Paschim Medinipur</div>
                </div>
                <!-- </div> -->
                
                <div class="id-title">IDENTITY CARD</div>
                <div class="id_session">2025-2026</div>
                
                <div class="security-strip"></div>
                
                <div class="card-content">
                    <div class="photo-section">
                        <div class="student-info">
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-user-graduate"></i>Name:</span>
                                <span class="info-value">Arghadip Das</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-user"></i>Father:</span>
                                <span class="info-value">Bibhas Das</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-calendar-alt"></i>D.O.B:</span>
                                <span class="info-value">12/01/2012</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-book"></i>Class:</span>
                                <span class="info-value">V</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-chalkboard"></i>Sec:</span>
                                <span class="info-value">A</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-hashtag"></i>Roll:</span>
                                <span class="info-value">025</span>
                            </div>
                        </div>
                        
                        <div class="photo-container">
                            <div class="photo-text">STUDENT PHOTO</div>
                        </div>
                    </div>
                    
                    <div class="address-section">
                        <div class="address-title"><i class="fas fa-map-marker-alt"></i>Address</div>
                        <div class="address-content">Keushi, Paschim Medinipur, 721123</div>
                    </div>
                    
                    <div class="signature-section">
                        <div class="signature-label">Signature of Principal</div>
                        <div class="principal-text">Principal</div>
                    </div>
                </div>
                
                <div class="card-footer"></div>
            </div>
        </div>
        
        <div class="actions">
            <button class="btn"><i class="fas fa-print"></i> Print ID Card</button>
            <button class="btn btn-secondary"><i class="fas fa-download"></i> Download</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Button functionality (placeholder)
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function() {
                    alert('Functionality would be implemented in a real application');
                });
            });
        });
    </script>
</body>
</html>