<style>
    .transaction {
    width: 95%;
    max-width: 900px;
    padding: 10px 20px;
    margin-top: 20px;
    border-radius: 10px;
    box-shadow: 0 0 5px #00000030;
}

.transaction .head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 15px;
}

.transaction .head #type span {
    font-weight: 500;
    font-size: 16px;
}

.transaction .head #date {
    font-size: 13px;
    text-align: right;
}

.transaction form {
    width: 100%;
    margin-top: 10px;
}

.transaction form .inputs {
    width: 100%;
    display: flex;
    gap: 50px;
}

.transaction form .inputs .atas {
    display: flex;
    flex-direction: column;
    gap: 15px;
    width: 100%;
}

.transaction form .inputs label {
    width: 100%;
}

.transaction form .inputs label p {
    font-size: 14px;
}

.transaction form .inputs label .special {
    display: flex;
    gap: 10px;
    width: 100%;
    justify-content: space-between;
}

.transaction form .inputs label input,
textarea {
    width: 100%;
    border-radius: 7px;
    padding: 2px 5px;
    outline: none;
    border: none;
    background: #00000010;
}

.transaction form .tombol {
    display: flex;
    width: 100%;
    gap: 40px;
    margin-top: 20px;
}

.transaction form .tombol button {
    width: 100%;
    cursor: pointer;
    padding: 5px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 500;
}

.transaction form .tombol button[type='reset'] {
    background: crimson;
    color: #fff;
}

.transaction form .tombol button[type='reset']:hover {
    background: rgb(153, 11, 40);
    color: #fff;
}

.transaction form .tombol button[type='submit'] {
    background: black;
}

.overflow-x-auto {
    width: 95%;
    max-width: 900px;
    padding: 10px;
    margin-top: 20px;
    border-radius: 10px;
    box-shadow: 0 0 5px #00000030;
    border: none;
}


.reprint{
    width: 95%;
    max-width: 900px;
    padding: 10px 20px;
    margin-top: 20px;
    border-radius: 10px;
    box-shadow: 0 0 5px #00000030;
}
.reprint .head{
    width: 250px;
    display: flex;
    align-items: center;
    border-radius: 5px;
    border: 1px solid #00000030;
    padding: 3px 5px;
    height: 35px;
}
.reprint .head input{
    border: none;
    outline: none;
    width: 100%;
    font-size: 14px;
}
.reprint .head button{
    cursor: pointer;
    background: red;
    border-radius: 50%;
    width: 29px;
}
.reprint .head button:hover{
    width: 30px;
}
.reprint .head button img{
    width: 100%;
}

.reprint .overflow-x-auto{
    width: 100%;
}

.reprint .pagination{
    width: 100%;
    display: flex;
    margin-top: 15px;
    font-size: 15px;
    gap: 10px;
    align-items: start;
}
.reprint .pagination a{
    display: flex;
    align-items: center;
    border-radius: 5px;
    margin-top: -1px;
}
.reprint .pagination a span{
    font-size: 20px;
}


.maintenance{
    width: 95%;
    max-width: 250px;
    padding: 10px 20px;
    margin-top: 20px;
    border-radius: 10px;
    box-shadow: 0 0 5px #00000030;
}
.maintenance button{
    width: 100%;
    border-radius: 7px;
}
.maintenance p{
    margin-top: 10px;
    font-size: 15px;
}
.maintenance #error{
    color: crimson;
}
.maintenance #success{
    color: green;
}


.auth{
    width: 95%;
    max-width: 350px;
    padding: 10px 20px;
    margin-top: 20px;
    border-radius: 10px;
    box-shadow: 0 0 5px #00000030;
    margin-bottom: 5px;
}
.auth #judul{
    text-align: center;
    font-weight: 500;
    font-size: 20px;
    margin-bottom: 10px;
}
.auth .inputs{
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.auth .inputs label{
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.auth .inputs label input{
    outline: none;
    background: #00000010;
    border: none;
    border-radius: 7px;
    font-size: 15px;
    padding: 3px 5px;
}
.auth button{
    border-radius: 10px;
    width: 100%;
    margin-top: 15px;
    font-weight: 500;
    padding: 3px;
    font-size: 15px;
}

#sign-error{
    color: crimson;
}
#sign-success{
    color: green;
}


.error-page{
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex: 1;
}
.error-page #code{
    font-size: 100px;
    font-weight: 1000;
}
.error-page #text{
    margin-top: -30px;
    font-size: 20px;
    font-weight: 500;
}


.table_customer{
    width: 95%;
    display: flex;
    flex-direction: column;
    margin-top: 20px;
    background: #fff;
    box-shadow: 0 0 5px #00000030;
    border-radius: 10px;
    padding: 10px;
    max-width: 1200px;
}
.table_customer form{
    display: flex;
    width: 100%;
    gap: 10px;
    justify-content: space-between;
    font-size: 15px;
}
.table_customer form .inputs{
    display: flex;
    max-width: 300px;
    width: 100%;
    gap: 10px;
    align-items: start;
}
.table_customer form .inputs input{
    outline: none;
    border-radius: 5px;
    width: 200px;
    padding: 0 5px;
    border: 2px solid #000;
    font-size: 15px;
}
.table_customer form .inputs button{
    border-radius: 5px;
    color: #fff;
    padding: 0px 10px;
    border: 2px solid #000;
    background: #000;
    cursor: pointer;
    font-weight: 500;
}
.table_customer form .inputs button:hover{
    background: #fff;
    color: #000;
}
.table_customer form .new a{
    border-radius: 5px;
    color: #fff;
    padding: 1px 10px;
    border: 2px solid #000;
    background: #000;
    cursor: pointer;
    font-weight: 500;
}
.table_customer form .new a:hover{
    background: #fff;
    color: #000;
}

.table_customer .overflow-x-auto{
    border: none;
    box-shadow: none;
    margin-top: 0;
    width: 100%;
    max-width: none;
}
.table_customer .overflow-x-auto a{
    padding: 2px 5px;
    border-radius: 4px;
    font-weight: 500;
}
.table_customer .overflow-x-auto #edit{
    background: orange;
    border: 2px solid orange;
    color: #fff;
}
.table_customer .overflow-x-auto #edit:hover{
    background: #fff;
    color: orange;
}
.table_customer .overflow-x-auto #delete{
    background: crimson;
    border: 2px solid crimson;
    color: #fff;
}
.table_customer .overflow-x-auto #delete:hover{
    background: #fff;
    color: crimson;
}


.form_customer{
    max-width: 400px;
    width: 95%;
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 20px;
}
.form_customer h1{
    text-align: center;
    font-size: 20px;
    color: #000;
    font-weight: 500;
}
.form_customer .inputs{
    margin-top: -10px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
}
.form_customer .inputs label{
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.form_customer .inputs label p{
    font-size: 14px;
    font-weight: 500;
}
.form_customer .inputs label input, textarea, select{
    background: none;
    border: 2px solid #000;
    padding: 2px 5px;
    border-radius: 7px;
}
.form_customer .inputs button{
    background: #000;
    color: #fff;
    font-weight: 500;
    padding: 5px;
    border-radius: 7px;
    width: 100%;
    border: 2px solid #000;
    cursor: pointer;
}
.form_customer .inputs button:hover{
    background: #fff;
    color: #000;
}

.form_customer .sure{
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 16px;
}
.form_customer .sure p{
    text-align: center;
}
.form_customer .sure span{
    text-align: center;
    font-weight: 600;
}
.form_customer .inputs #delete{
    background: crimson;
    border: 2px solid crimson;
    color: #fff;
}
.form_customer .inputs #delete:hover{
    background: #fff;
    color: crimson;
}
.form_customer .inputs #cancel{
    background: orange;
    border: 2px solid orange;
    color: #fff;
}
.form_customer .inputs #cancel:hover{
    background: #fff;
    color: orange;
}



@media screen and (max-width: 600px) {
    .transaction form .inputs {
        gap: 20px;
    }
}
</style>