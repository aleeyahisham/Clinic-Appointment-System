<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Special Doctors</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .section_header {
            text-align: center;
            margin: 30px 0;
            color: #343a40;
        }
        .doctor_grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .doctor_grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.doctor_card {
    text-align: center;
    box-shadow: 5px 5px 20px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    cursor: pointer;
    overflow: hidden;
    padding: 1rem;
    background-color: #fff;
}

.doctor_card_image {
    position: relative;
    overflow: hidden;
}

.doctor_card_image img {
    width: 100%;
    height: auto;
    border-radius: 10px;
}

.doctor_card h4 {
    margin-top: 1rem;
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-dark);
}

.doctor_card p {
    margin-bottom: 1rem;
    color: var(--text-light);
}
    </style>
</head>
<body>
    

    <h2 class="section_header">Our Special Doctors</h2>
    <div class="doctor_grid">
        <div class="doctor_card">
            <div class="doctor_card_image">
                <img src="../img/pediatric.jpg" alt="Pediatrician">
            </div>
            <h4>DR. IMMA ISNIZA BINTI ISMAIL</h4>
            <p>Pediatric</p>
            <p>Bac. Sc (Sains Perubatan), MD (UPM), Doc. Orthopaedic & Traumatology (UKM)</p>
        </div>
        <div class="doctor_card">
            <div class="doctor_card_image">
                <img src="../img/pakarsakitpuan.jpg" alt="Gynecologist">
            </div>
            <h4>DR. KHADIJAH MOHD NOR</h4>
            <p>Gynecologist</p>
            <p>MD (USM), MS ORL-HNS (UM)</p>
        </div>
        <div class="doctor_card">
            <div class="doctor_card_image">
                <img src="../img/pakarkeluarga.jpg" alt="Family Medicine Specialist">
            </div>
            <h4>DR. NURAIDA BINTI BAHARUDDIN</h4>
            <p>Family Medicine Specialist</p>
            <p>MBBChBAO (Ire), MAFP/FRACGP</p>
        </div>
        <div class="doctor_card">
            <div class="doctor_card_image">
                <img src="../img/ent.jpg" alt="Otolaryngologist">
            </div>
            <h4>DR. ATIQAH FARAH BINTI ZAKARIA</h4>
            <p>Otolaryngologist</p>
            <p>MD (UKM), MS ORL HNS (UKM)</p>
        </div>
        <div class="doctor_card">
            <div class="doctor_card_image">
                <img src="../img/pakardalaman.jpg" alt="Internal Specialist">
            </div>
            <h4>DR. RAJA ABDUL WAFY RAJA MUHAMMAD ROOSHDI</h4>
            <p>Internal Specialist</p>
            <p>MD (UKM), MMed Int Med (USM)</p>
        </div>
        <div class="doctor_card">
            <div class="doctor_card_image">
                <img src="../img/pakarrehab.jpg" alt="Rehab Specialist">
            </div>
            <h4>DR. IZWAN ZUHRIN BIN ABDUL MALEK</h4>
            <p>Rehab Specialist</p>
            <p>MBBS (Malaya)</p>
        </div>
    </div>

</body>
</html>
