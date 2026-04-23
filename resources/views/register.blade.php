@extends('layout.master')
@section('title','shop @Garden')
@section('konten')

    
    <h1>Buat Account Baru!</h1>
    <h2>Sign Up Form</h2>
    <form action="{{ url('/register') }}" method="POST">
        @csrf
        <label>First name:</label><br>
        <input type="text" name="first_name"><br><br>

        <label>Last name:</label><br>
        <input type="text" name="last_name"><br><br>

        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male"> Male<br>
        <input type="radio" name="gender" value="Female"> Female<br>
        <input type="radio" name="gender" value="Other"> Other<br><br>

        <label>Nationality:</label>
        <select name="nationality">
            <option value="Indonesian">Indonesian</option>
            <option value="Singaporean">Singaporean</option>
            <option value="Malaysian">Malaysian</option>
            <option value="Australian">Australian</option>
        </select><br><br>

        <label>Language Spoken:</label><br>
        <input type="checkbox" name="language[]" value="Bahasa Indonesia"> Bahasa Indonesia<br>
        <input type="checkbox" name="language[]" value="English"> English<br>
        <input type="checkbox" name="language[]" value="Other"> Other<br><br>

        <label>Bio:</label><br>
        <textarea name="bio" rows="3" cols="40"></textarea><br><br>

        <input type="submit" value="Sign Up">
    </form>
    <br> <a href="/">Kembali</a>

@endsection