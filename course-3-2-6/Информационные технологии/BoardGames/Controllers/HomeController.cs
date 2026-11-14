using BoardGames.Data;
using BoardGames.Models.Dto;
using Microsoft.AspNetCore.Mvc;

namespace BoardGames.Controllers;

public class HomeController(ApplicationDbContext db) : Controller
{
    public IActionResult Index()
    {
        var games = GamePreviewViewDto.FromGames(db.Games).OrderBy(game => game.Id).Take(3).ToList();
        return View(games);
    }

    public IActionResult Privacy()
    {
        return View();
    }
}
