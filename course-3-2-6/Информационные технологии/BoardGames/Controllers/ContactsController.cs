using BoardGames.Data;
using BoardGames.Models;
using BoardGames.Models.Dto;
using Microsoft.AspNetCore.Mvc;

namespace BoardGames.Controllers;

[Route("Home/[action]/{id?}")]
public class ContactsController(ApplicationDbContext db) : Controller
{
    private const string ContactsView = "~/Views/Home/Contacts.cshtml";

    [HttpGet]
    public IActionResult Contacts()
    {
        return View(ContactsView, new ContactViewDto());
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult Contacts(ContactViewDto model)
    {
        if (!ModelState.IsValid)
        {
            return View(ContactsView, model);
        }

        db.ContactMessages.Add(new ContactMessage
        {
            Name = model.Name.Trim(),
            Email = model.Email.Trim(),
            Message = model.Message.Trim()
        });
        db.SaveChanges();
        TempData["ContactStatus"] = "Сообщение отправлено";
        return RedirectToAction("Contacts");
    }
}
