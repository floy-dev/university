namespace BoardGames.Models;

public class Game
{
    public int Id { get; set; }
    public string Title { get; set; } = "";
    public int CategoryId { get; set; }
    public Category Category { get; set; } = null!;
    public string Description { get; set; } = "";
    public int MinPlayers { get; set; }
    public int MaxPlayers { get; set; }
    public int MinMinutes { get; set; }
    public int MaxMinutes { get; set; }
    public string? ImagePath { get; set; }
    public byte[]? ImageData { get; set; }
    public string? ImageContentType { get; set; }
}
