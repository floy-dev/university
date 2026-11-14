using BoardGames.Data;
using BoardGames.Models;
using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Mvc;

namespace BoardGames.Controllers.Admin;

[Authorize(Policy = "Administrator")]
[Route("Admin/[action]/{id?}")]
public class MessagesController(ApplicationDbContext db) : Controller
{
    [HttpGet]
    public IActionResult Messages(string? filter)
    {
        IQueryable<ContactMessage> query = db.ContactMessages;
        if (filter == "unread")
        {
            query = query.Where(message => !message.IsRead);
        }
        if (filter == "read")
        {
            query = query.Where(message => message.IsRead);
        }
        ViewData["Filter"] = filter;
        return View("~/Views/Admin/Messages.cshtml", query.OrderByDescending(message => message.CreatedAt).ThenByDescending(message => message.Id).ToList());
    }

    [HttpGet]
    public IActionResult Message(int id)
    {
        var message = db.ContactMessages.FirstOrDefault(message => message.Id == id);
        return message == null ? NotFound() : View("~/Views/Admin/Message.cshtml", message);
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult SetMessageRead(int id, bool isRead)
    {
        var message = db.ContactMessages.Find(id);
        if (message == null)
        {
            return NotFound();
        }
        message.IsRead = isRead;
        db.SaveChanges();
        return RedirectToAction("Message", new { id });
    }
}
