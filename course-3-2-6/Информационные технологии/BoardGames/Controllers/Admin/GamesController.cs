using BoardGames.Data;
using BoardGames.Models;
using BoardGames.Models.Dto;
using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Mvc;

namespace BoardGames.Controllers.Admin;

[Authorize(Policy = "Administrator")]
[Route("Admin/[action]/{id?}")]
public class GamesController(ApplicationDbContext db) : Controller
{
    private const string GameFormView = "~/Views/Admin/GameForm.cshtml";

    [HttpGet("/Admin")]
    [HttpGet("/Admin/Index/{id?}")]
    public IActionResult Index()
    {
        return RedirectToAction("Games");
    }

    [HttpGet]
    public IActionResult Games()
    {
        return View("~/Views/Admin/Games.cshtml", db.Games.OrderBy(game => game.Id).Select(game => new GamePreviewViewDto
        {
            Id = game.Id, Title = game.Title, Category = game.Category, Description = game.Description,
            MinPlayers = game.MinPlayers, MaxPlayers = game.MaxPlayers,
            MinMinutes = game.MinMinutes, MaxMinutes = game.MaxMinutes
        }).ToList());
    }

    [HttpGet]
    public IActionResult CreateGame()
    {
        return View(GameFormView, new GameEditViewDto());
    }

    [HttpGet]
    public IActionResult EditGame(int id)
    {
        var game = db.Games.FirstOrDefault(game => game.Id == id);
        if (game is null)
        {
            return NotFound();
        }
        return View(GameFormView, new GameEditViewDto
        {
            Id = game.Id, Title = game.Title, Category = game.Category, Description = game.Description,
            MinPlayers = game.MinPlayers, MaxPlayers = game.MaxPlayers,
            MinMinutes = game.MinMinutes, MaxMinutes = game.MaxMinutes
        });
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    [RequestSizeLimit(6 * 1024 * 1024)]
    public IActionResult SaveGame(GameEditViewDto model)
    {
        var game = model.Id == 0 ? new Game() : db.Games.Find(model.Id);
        if (game is null)
        {
            return NotFound();
        }
        if (model.Id == 0 && model.Image is null)
        {
            ModelState.AddModelError("Image", "Добавьте изображение игры");
        }
        byte[]? imageData = null;
        string? contentType = "image/png";
        if (model.Image is not null)
        {
            using var stream = new MemoryStream();
            model.Image.CopyTo(stream);
            imageData = stream.ToArray();
        }
        if (!ModelState.IsValid)
        {
            return View(GameFormView, model);
        }
        
        game.Title = model.Title.Trim();
        game.Category = model.Category;
        game.Description = model.Description.Trim();
        game.MinPlayers = model.MinPlayers!.Value;
        game.MaxPlayers = model.MaxPlayers!.Value;
        game.MinMinutes = model.MinMinutes!.Value;
        game.MaxMinutes = model.MaxMinutes!.Value;
        if (imageData is not null)
        {
            game.ImageData = imageData;
            game.ImageContentType = contentType;
            game.ImagePath = null;
        }
        if (model.Id == 0)
        {
            db.Games.Add(game);
        }
        db.SaveChanges();
        TempData["Status"] = "Карточка игры сохранена";
        return RedirectToAction("Games");
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult DeleteGame(int id)
    {
        var game = db.Games.Find(id);
        if (game is null)
        {
            return NotFound();
        }
        db.Games.Remove(game);
        db.SaveChanges();
        TempData["Status"] = "Игра удалена";
        return RedirectToAction("Games");
    }
}
