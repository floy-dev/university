namespace BoardGames.Models.Dto;

public class GamePreviewViewDto
{
    public int Id { get; init; }
    public string Title { get; init; } = "";
    public string Category { get; init; } = "";
    public string Description { get; init; } = "";
    public string ImageUrl { get; init; } = "";
    public int? MinPlayers { get; init; }
    public int? MaxPlayers { get; init; }
    public int? MinMinutes { get; init; }
    public int? MaxMinutes { get; init; }

    public static IQueryable<GamePreviewViewDto> FromGames(IQueryable<Game> games)
    {
        return games.Select(game => new GamePreviewViewDto
        {
            Id = game.Id,
            Title = game.Title,
            Category = game.Category.Name,
            Description = game.Description,
            MinPlayers = game.MinPlayers,
            MaxPlayers = game.MaxPlayers,
            MinMinutes = game.MinMinutes,
            MaxMinutes = game.MaxMinutes
        });
    }
}
