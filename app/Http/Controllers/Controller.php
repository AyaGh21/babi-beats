<?php


namespace App\Http\Controllers;

use App\Models\Artist; // make sure you have an Artist model
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        return Artist::all(); // return all artists from database
    }
}
