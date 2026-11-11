using BoardGames.Data;
using BoardGames.Models;
using BoardGames.Models.Dto;
using Microsoft.AspNetCore.Mvc;

namespace BoardGames.Controllers;

public class HomeController(ApplicationDbContext db) : Controller
{
    public IActionResult Index()
    {
        return View(Cards().OrderBy(game => game.Id).Take(3).ToList());
    }

    public IActionResult Games(string? category)
    {
        var query = Cards();
        if (category is "Стратегия" or "Для семьи" or "Для компании")
        {
            query = query.Where(game => game.Category == category);
        }
        else
        {
            category = null;
        }
        ViewData["Category"] = category;
        return View(query.OrderBy(game => game.Id).ToList());
    }

    public IActionResult GameImage(int id)
    {
        var image = db.Games.Where(game => game.Id == id)
            .Select(game => new { game.ImageData, game.ImageContentType, game.ImagePath }).FirstOrDefault();
        if (image is null)
        {
            return NotFound();
        }
        if (image.ImageData is not null && image.ImageContentType is not null)
        {
            return File(image.ImageData, image.ImageContentType);
        }
        return string.IsNullOrEmpty(image.ImagePath) ? NotFound() : LocalRedirect(Url.Content(image.ImagePath));
    }

    public IActionResult Schedule()
    {
        return View(db.Schedules.OrderBy(schedule => schedule.Id).ToList());
    }

    [HttpGet]
    public IActionResult Contacts()
    {
        return View(new ContactViewDto());
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult Contacts(ContactViewDto model)
    {
        if (!ModelState.IsValid)
        {
            return View(model);
        }
        db.ContactMessages.Add(new ContactMessage
        {
            Name = model.Name.Trim(), Email = model.Email.Trim(), Message = model.Message.Trim()
        });
        db.SaveChanges();
        TempData["ContactStatus"] = "Сообщение отправлено";
        return RedirectToAction("Contacts");
    }

    public IActionResult Privacy()
    {
        return View();
    }

    private IQueryable<GamePreviewViewDto> Cards()
    {
        return db.Games.Select(game => new GamePreviewViewDto
        {
            Id = game.Id, Title = game.Title, Category = game.Category, Description = game.Description,
            MinPlayers = game.MinPlayers, MaxPlayers = game.MaxPlayers,
            MinMinutes = game.MinMinutes, MaxMinutes = game.MaxMinutes
        });
    }
}
