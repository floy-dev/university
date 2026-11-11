using BoardGames.Data;
using ColorlibHQ.AdminLTE.AspNetCore;
using Microsoft.AspNetCore.Identity;
using Microsoft.EntityFrameworkCore;
using Npgsql;

var builder = WebApplication.CreateBuilder(args);

// подключение Entity Framework
var connection = new NpgsqlConnectionStringBuilder(builder.Configuration.GetConnectionString("DefaultConnection"))
{
    Password = builder.Configuration["Postgres:Password"] ?? ""
};

builder.Services.AddDbContext<ApplicationDbContext>(options => options.UseNpgsql(connection.ConnectionString));
builder.Services.AddControllersWithViews();
// Добавляем админ панель
builder.Services.AddAdminLte(builder.Configuration);
builder.Services.AddHttpContextAccessor();
// аутентификация
builder.Services.AddIdentityCore<IdentityUser>(options =>
    {
        options.User.RequireUniqueEmail = true;
        options.Password.RequiredLength = 8;
    })
    .AddEntityFrameworkStores<ApplicationDbContext>()
    .AddSignInManager();
builder.Services.AddAuthentication(options =>
{
    options.DefaultScheme = IdentityConstants.ApplicationScheme;
    options.DefaultSignInScheme = IdentityConstants.ExternalScheme;
}).AddIdentityCookies();
builder.Services.ConfigureApplicationCookie(options =>
{
    options.LoginPath = "/Security/Login";
    options.AccessDeniedPath = options.LoginPath;
    options.Cookie.Name = "BoardGames.Admin";
    options.ExpireTimeSpan = TimeSpan.FromHours(8);
    options.SlidingExpiration = true;
    options.Events.OnRedirectToLogin = context =>
    {
        context.Response.Redirect(context.Request.PathBase + context.Options.LoginPath);
        return Task.CompletedTask;
    };
    options.Events.OnRedirectToAccessDenied = options.Events.OnRedirectToLogin;
    options.Events.OnRedirectToReturnUrl = _ => Task.CompletedTask;
});

// администратор
string? administratorEmail = builder.Configuration["Administrator:Email"];
builder.Services.AddAuthorization(options => options.AddPolicy("Administrator", policy =>
    policy.RequireAuthenticatedUser().RequireAssertion(context =>
        string.Equals(context.User.Identity?.Name, administratorEmail, StringComparison.OrdinalIgnoreCase))));

var app = builder.Build();

app.UseHttpsRedirection();
app.UseRouting();
app.UseAuthentication();
app.UseAuthorization();
app.MapStaticAssets();
app.MapControllerRoute(name: "default", pattern: "{controller=Home}/{action=Index}/{id?}").WithStaticAssets();
app.Run();
